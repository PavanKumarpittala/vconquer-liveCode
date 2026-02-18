<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use App\Http\Controllers\QuotationController;
use App\Models\Item;
use App\Models\Quotation;
use App\Models\QuotationCart;
use App\Models\QuotationItem;
use App\Models\SapCustomer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MobileQuotationController extends Controller
{
    public function addToCart(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'productId' => 'required|integer',
            'customerId' => 'required|integer',
            'quantities' => 'required|integer',
            'cardCode' => 'required',
        ]);

        if ($validatedData['quantities'] == 0) {
            $cart = QuotationCart::where('item_id',$validatedData['productId'])
                                    ->where('customer_id',$validatedData['customerId'])
                                    ->delete();

            return response()->json([
                'message' => 'Product removed from cart successfully!',
            ], 201);
        }

        // Store data in the cart
        $cart = QuotationCart::where('item_id',$validatedData['productId'])
                                ->where('customer_id',$validatedData['customerId'])
                                ->first();


        // if ($cart)
        // {
        //     $cart->update(['quantity' => $validatedData['quantities']]);


        //     return response()->json([
        //         'message' => 'Product updated to cart successfully!',
        //         'cart' => $cart
        //     ], 201);


        // } else
        // {

            $item = Item::findOrFail($validatedData['productId']);

            $cust = SapCustomer::where('card_code', $validatedData['cardCode'])->first();

            if (!$cust) {
                return response()->json(['Customer Code is Not Avaialble']);
            }
            $priceInfo = DB::table('item_price_list')
                            ->where('price_list_no', $cust->price_list_no)
                            ->where('item_no', $item->item_no)
                            ->first();

            $quantity = $validatedData['quantities'];
            $price = $priceInfo->price ?? 0;

            $disc_percent = $request->discount ?? 0;
            $disc_value  = $price * $disc_percent / 100;
            $price_af_disc = $price -  $disc_value;
            $price_total_af_disc = round($quantity * $price_af_disc);
            $gst_rate = $item->gst_rate;
            $gst_value = round($price_total_af_disc *  $gst_rate / 100);
            $subtotal =  $price_total_af_disc + $gst_value;

            $sql_input = [
                'item_id' => $validatedData['productId'],
                'customer_id' => $validatedData['customerId'],
                'card_code' => $validatedData['cardCode'],
                'quantity' => $validatedData['quantities'],
                'item_id' => $validatedData['productId'],
                'item_no' => $item->item_no,
                'item_desc'=> $item->item_desc,
                'price' =>  $price,
                'disc_percent' =>  $disc_percent,
                'disc_value' =>  $disc_value,
                'price_af_disc' => $price_af_disc,
                'price_total_af_disc' => $price_total_af_disc,
                'gst_rate' =>  $gst_rate,
                'gst_value' =>  $gst_value,
                'subtotal' => $subtotal
            ];

            if ($cart) {
                 DB::table('quotation_carts')->where('id', $cart->id)->update($sql_input);
                 $cartId =$cart->id;
            } else {
                $cartId = DB::table('quotation_carts')->insertGetId($sql_input);
            }

            $cart = DB::table('quotation_carts')->where('id',  $cartId)->first();

        // }


        return response()->json([
            'message' => 'Product added to cart successfully!',
            'cart' => $cart
        ], 201);
    }

    public function getCartDetailsByCustomerId($customerId)
    {
        $cartItems = QuotationCart::where('quotation_carts.customer_id', $customerId)
        // ->leftJoin('items', 'quotation_carts.item_id', '=', 'items.id')
        ->get();

        $total_quantity = 0;
        $total_after_disc = 0;
        $total_tax_value = 0;
        $total_amount = 0;

        foreach($cartItems as $item) {
            $total_quantity += $item->quantity;
            $total_after_disc += $item->price_total_af_disc;
            $total_tax_value += $item->gst_value;
            $total_amount += $item->subtotal;
        }

        return response()->json([
            'success' => true,
            'message' => "Cart details for customer with id $customerId",
            'data' => $cartItems,
            'total_quantity' => $total_quantity,
            'total_after_disc' => $total_after_disc,
            'total_tax_value' => $total_tax_value,
            'total_amount' => $total_amount,
        ]);
    }

    public function createQuotationFromCart(Request $request)
    {
        $customerId = $request->customerId;

        DB::beginTransaction();

        try {
            // Fetch cart items for the given customer ID
            $cartItems = QuotationCart::where('customer_id', $customerId)->get();

            if ($cartItems->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No items found in cart for this customer.'
                ]);
            }

            $cust = SapCustomer::findOrFail($customerId);

            if (!$cust) {
                return response()->json([
                    'success' => false,
                    'message' => 'Customer Id is required'
                ]);
            }

            [$quotationPrefixNo, $quotationNo] = $this->getQuotationPrefixNo();
            // Create a new quotation
            $quotation = Quotation::create([
                    'customer_webid' => $cust->card_code,
                    'customer_code' => $cust->card_code,
                    'customer_commonname' => $cust->u_trpbpnm,
                    'address_id' => $request->address_id ?? 0,
                    'contact_id' => $request->contact_id ?? 0,
                    'status_id' => 1,
                    'payment_term' =>  $request->payment_term,
                    'valid_till' => $request->valid_till ?? null,
                    'remarks' => $request->remarks,
                    'user_id' => Auth::user()->id,
                    'quotation_date' => date('Y-m-d'),
                    'taxes' => $request->taxes ?? null,
                    'availablity' => $request->availablity ?? null,
                    'freight' => $request->freight ?? null,
                    'branch_name' => $request->branch ?? null,
                    'address_shipto' => $request->address_shipto ?? null,
                    'delivery_term' => $request->delivery_term ?? null,
                    'other_term_condition' => $request->other_term_condition ?? null,
                    'quotation_no_prefix' => $quotationPrefixNo,
                    'quotation_no' => $quotationNo

            ]);

            // Add items from cart to the quotation_items table
            $total_quantity = 0;
            $total_after_disc = 0;
            $total_tax_value = 0;
            $total_amount = 0;

            foreach ($cartItems as $item) {

                $total_quantity += $item->quantity;
                $total_after_disc += $item->price_total_af_disc;
                $total_tax_value += $item->gst_value;
                $total_amount += $item->subtotal;


                QuotationItem::create([

                    'quotation_id' => $quotation->id,
                    'item_id' =>  $item->id,
                    'item_no' =>  $item->item_no,
                    'item_desc' =>  $item->item_desc,
                    'quantity' =>$item->quantity,
                    'uom_code' => $item->uom_code,
                    'price' => $item->price,
                    'disc_percent' =>  $item->disc_percent,
                    'disc_value' => $item->disc_value,
                    'price_af_disc' =>$item->price_af_disc,
                    'price_total_af_disc' => $item->price_total_af_disc,
                    'gst_rate' =>  $item->gst_rate,
                    'gst_value' => $item->gst_value,
                    'subtotal' =>$item->subtotal,
                ]);
            }

            $update =  DB::table('quotations')->where('id', $quotation->id)->update([
                'total_quantity' => $total_quantity,
                'total_after_disc' => $total_after_disc,
                'total_tax_value' => $total_tax_value,
                'total_amount' => $total_amount
            ]);

            // Optional: Clear the customer’s cart
            QuotationCart::where('customer_id', $customerId)->delete();

            $quotationController = new QuotationController();
            $quotationController->generatePDF($quotation->id);

            DB::commit();


            return response()->json([
                'success' => true,
                'message' => 'Quotation created successfully.',
                'data' => $quotation
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating quotation:', ['message' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to create quotation. Please try again later.'
            ]);
        }
    }


    public function QuaotationList()
    {

        $quotations = DB::table('quotations')->get();

        return response()->json([
            'success' => true,
            'message' => "Quotation List",
            'data' => $quotations
        ]);


        // code...
    }




    function getQuotationPrefixNo()
    {
        try {

            $prefix = 'SQ';
            $quotation = DB::table('quotations')->orderBy('quotation_no', 'desc')->first();

            if (!empty($quotation->quotation_no))
            {
                $lastNumber = $quotation->quotation_no + 1;
            } else {
                $lastNumber = 1;
            }
            $quotationPrefixCode = $prefix . str_pad($lastNumber, 6, '0', STR_PAD_LEFT);

            $lastCustomer = DB::table('quotations')->where('quotation_no_prefix', $quotationPrefixCode)->first();
            if ($lastCustomer) {
                return $this->getCardCode();
            } else {

                return [$quotationPrefixCode, $lastNumber];
            }
        } catch (\Exception $e) {
            Log::info('Failed Create' . $e->getMessage());
            return [false, false];
        }
    }


}
