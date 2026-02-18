<form id="customer_create_form" action="javascript:void(0)" method="POST">
    {{ csrf_field() }}

    <input type="hidden" name="customer_name" id="customer_name" />
    <div id="indCustomerCreationGroup" style="display: none">
        <hr>
        <div class="row mt-2" id="CustomerFormFields">
            <div class="col-md-4 ">
                <div class="form-group">
                    <label for="customer_id">Customer:</label>
                    <select required onchange="customerSection()" class="form-control" name="customer_id" id="customer_id" data-live-search="true">
                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label for="customer_types">Types</label>
                    <select class="form-control" id="customer_types" name="customer_types">
                        <option value="lead">Lead</option>
                        <option value="customer">Customer</option>
                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label for="refresh">Refresh</label>
                    <select class="form-control" id="refresh" name="refresh">
                        <option value="">Select Refresh</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select>
                </div>
            </div>

            <div class="col-md-4" id='sales-name-field'>
                <div class="form-group">
                    <label for="sales_name">SalesEmpName:</label>
                    <input type="text" class="form-control" name="sales_name" id="sales_name" disabled>
                </div>
            </div>
        </div>


        <div class="row mt-2" id="individualCustomerGroup" style="display: none">

             <div class="col-md-4">
                <div class="form-group">
                    <label for="users">SalesEmpName:</label>
                    <select class="form-control" name="sales_emp_name" id="sales_emp_name" data-live-search="true">
                    <option selected value="">Select SaleEmpName</option>
                    @foreach($users as $user)
                    <option value="{{$user->id}}">{{$user->name}}</option>
                    @endForeach

                    </select>
                </div>
            </div>



            <div class="col-md-4">
                <div class="form-group">
                    <label for="card_code">Notes</label>
                    <textarea maxlength="100" rows="2" class="form-control" id="notes" name="notes" placeholder="Notes"></textarea>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input required type="text" class="form-control" id="email" name="email" placeholder="Email">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label for="phone1">Mobile Number</label>
                    <input type="text" class="form-control" id="phone1" name="phone1" placeholder="Contact Person">
                </div>
            </div>


            {{-- <div class="col-md-4">
                <div class="form-group">
                    <label for="phone2">Alternate Mobile Number</label>
                    <input type="text" class="form-control" id="phone2" name="phone2" placeholder="Contact Person">
                </div>
            </div> --}}

            <div class="col-md-4">
                <div class="form-group">
                    <label for="category">Category:</label>
                    <select class="form-control" name="category" id="category" data-live-search="true">
                        <option selected value="">Select Category</option>
                        @foreach ($categories as $category)
                        <option value="{{ $category->name }}">{{ $category->name }}
                        </option>
                        @endForeach
                    </select>
                </div>
            </div>

            {{-- <div class="col-md-4">
                <div class="form-group">
                    <label for="category">Category:</label>
                    <select class="form-control" id="category" name="category">
                        <option value="SMB">SMB</option>
                    </select>
                </div>
            </div> --}}

            <div class="col-md-4">
                <div class="form-group">
                    <label for="subcategory">SubCategory:</label>
                    <select class="form-control" name="subcategory" id="subcategory" data-live-search="true">
                        <option selected value="">Select SubCategory</option>
                        @foreach ($subcategories as $scategory)
                        <option value="{{ $scategory->name }}">{{ $scategory->name }}
                        </option>
                        @endForeach
                    </select>
                </div>
            </div>

            {{-- <div class="col-md-4">
                <div class="form-group">
                    <label for="subcategory">SubCategory:</label>
                    <select class="form-control" id="subcategory" name="subcategory">
                        <option value="SMB">SMB</option>
                    </select>
                </div>
            </div> --}}

            <div class="col-md-4">
                <div class="form-group">
                    <label for="lead_source">Lead source</label>
                    <select class="form-control" id="lead_source" name="lead_source" onchange="EnableOtherLead();">
                        <option value="">Select Lead Type</option>
                        <option value="facebook">Facebook</option>
                        <option value="whatsapp">Whatsapp</option>
                        <option value="linkedin">Linkedin</option>
                        <option value="event">Event</option>
                        <option value="other">Other Lead Source</option>
                    </select>
                    <br>
                     <input type="text" class="form-control" id="define_new" name="define_new" placeholder="Add your Lead Source" style="display:none">

                </div>
            </div>


            <div class="col-md-4">
                <div class="form-group">
                    <label for="lead_type">Lead Types</label>
                    <select class="form-control" id="lead_type" name="lead_type">
                        <option value="">Select Lead Type</option>
                        <option value="cold">Cold</option>
                        <option value="warm">Warm</option>
                        <option value="hot">Hot</option>
                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label for="exp_conversion_date">Expected Conversation Date:</label>
                    <input type="date" class="form-control" name="exp_conversion_date" id="exp_conversion_date">
                </div>
            </div>

            <!------------22-05-2025--------------->
            <div class="col-md-4">
                            <div class="form-group">
                                <label for="oem_list">OEM</label>
                                <select class="form-control" name="oem_list" id="oem_list" data-live-search="true" required>
                                    <option selected disabled>OEM</option>
                                    <option value="committed">Palo Alto</option>
                                    <option value="JAMF">JAMF</option>
                                    <option value="Hexnode">Hexnode</option>
                                    <option value="Cisco">Cisco</option>
                                    <option value="Eventus">Eventus</option>
                                    <option value="Microsoft">Microsoft</option>
                                    <option value="Veeam">Veeam</option>
                                    <option value="Omnissa">Omnissa</option>
                                    <option value="Fortinet">Fortinet</option>
                                    <option value="Security">Security</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="opportunity_size">Opportunity Size</label>
                                <input required type="text" class="form-control" id="opportunity_size" name="opportunity_size" placeholder="Opportunity Size">
                            </div>
                        </div>

                        
                            <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="solution_architect_name">Solution Architect Name: </label>
                                        <select  class="form-control" name="solution_architect_name" id="solution_architect_name" data-live-search="true" required>
                                            <option selected value="">Select Solution Architect Name</option>
                                            @foreach ($solution_architect_name as $master)
                                                <option value="{{ $master->id }}">{{ $master->name }}</option>
                                            @endforeach
                                            @if (Auth::user()->role == 1)
                                            <option value="add_new">Add New</option>
                                            @endif
                                        </select>
                                    </div>
                            </div>
                                <!-- Input for Add New Warranty -->
                                <div class="col-md-4" id="define_new_container" style="display:none;">
                                    <div class="form-group">
                                        <label for="define_new">Add Solution Architect Name: </label>
                                        <input type="text" class="form-control" id="define_new" name="define_new" placeholder="Add solution architect name">
                                    </div>
                                </div>
                                <!-------------END______________22-05-2025----->

            <hr>
            <h6>Customer Addresses</h6>
            <hr>
            <h6 style="text-align:center;">Shipping Address</h6>
            <div class="row mt-2" id="contact-addresses-input-row">


                <!-- Address Section (Shipping) -->
                <div class="shipping-address-section">
                    <div class="row">
                        {{-- <div class="col-md-4">
                    <div class="form-group">
                        <label for="adress_type">Addresses</label>
                        <select class="form-control" name="adress_type" id="adress_type">
                            <option value="S">Shiping TO</option>
                        </select>
                    </div>
                </div> --}}

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="gst_number">GST Number</label>
                                <input type="text" class="form-control" name="gst_number" id="gst_number" placeholder="GST Number" maxlength="15">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="street">Street:</label>
                                <textarea maxlength="100" rows="6" class="form-control" name="street" id="street" placeholder="Street"></textarea>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="country">Country:</label>
                                <select class="form-control" name="country" id="country" onchange="defaultContactStateSection()">
                                    <option value="">Select Country</option>
                                    @foreach ($countries as $country)
                                    <option value="{{ $country->name }}">{{ $country->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="state">State:</label>
                                <select class="form-control" name="state" id="state">
                                    <option value="">Select State</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="city">City:</label>
                                <input type="text" class="form-control" name="new_city" id="new_city" placeholder="City">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="zip_code">pincode:</label>
                                <input type="text" class="form-control" value="" id="zip_code" name="zip_code" placeholder="ZipCode">
                                <a class="location-link" href="javascript:void(0)" onclick="getLocationByZipcodeNumber()">Get Location</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; align-items: center;">
                    <label style="margin-bottom: 10px;">Is Your Billing Address Same as Shipping?</label>
                    <div style="display: flex; justify-content: center;">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="billing_same_as_shipping" id="billing_yes" value="1" onclick="toggleBillingAddress(true)">
                            <label class="form-check-label" for="billing_yes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="billing_same_as_shipping" id="billing_no" value="0" onclick="toggleBillingAddress(false)">
                            <label class="form-check-label" for="billing_no">No</label>
                        </div>
                    </div>
                </div>
                <hr>
                <!-- Billing Address Section -->
                <div id="billing-address-section" style="display: none;">
                    <h6 style="text-align:center;">Billing Address</h6>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="gst_number_billing">GST Number</label>
                                <input type="text" class="form-control" name="gst_number_billing" placeholder="GST Number">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="street_billing">Street:</label>
                                <textarea maxlength="100" rows="6" class="form-control" name="street_billing" placeholder="Street"></textarea>
                            </div>
                        </div>
                        {{-- <div class="col-md-4">
                            <div class="form-group">
                                <label for="country_billing">Country:</label>
                                <select required class="form-control" name="country_billing" id="country_billing" onchange="defaultContactStateSectionBilling()">
                                    <option value="">Select Country</option>
                                    @foreach ($countries as $country)
                                    <option value="{{ $country->name }}">{{ $country->name }}</option>
                        @endforeach
                        </select>
                    </div>
                </div> --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="country_billing">Country:</label>
                        <select class="form-control" name="country_billing" id="country_billing" onchange="defaultContactStateSectionBilling()">
                            <option value="">Select Country</option>
                            @foreach ($countries as $country)
                            <option value="{{ $country->name }}">{{ $country->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="state_billing">State:</label>
                        <select class="form-control" name="state_billing" id="state_billing">
                            <option value="">Select State</option>
                        </select>
                        {{-- <input required type="text" class="form-control" name="state_billing" id="state_billing" placeholder="STATE"> --}}
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="city_billing">City:</label>
                        <input type="text" class="form-control" name="new_city_billing" id="new_city_billing" placeholder="City">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="zip_code_billing">ZipCode:</label>
                        <input type="text" class="form-control" id="zip_code_billing" name="zip_code_billing" placeholder="ZipCode">
                        <a class="location-link" href="javascript:void(0)" onclick="getLocationByZipcodeNumberBilling()">Get Location</a>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <!-- Customer Contacts Section -->
    <hr />
    <h6>Customer Contacts <button type="button" class="btn btn-success btn-rounded" onclick="addRow()"><i class="ti-plus"></i></button> </h6>

    <div id="gst-input-row">
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <input type="text" class="form-control" name="gst_cnt_name[]" placeholder="Name">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <input type="text" class="form-control" name="gst_cnt_desig[]" placeholder="Designation">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <input type="text" class="form-control" name="gst_cnt_contactno[]" placeholder="Contact No">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <input type="text" class="form-control" name="gst_cnt_tel1[]" placeholder="Alt. Contact No">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <input type="email" class="form-control" name="gst_cnt_email[]" placeholder="Email">
                </div>
            </div>
            <div class="col-md-1"></div>
        </div>
    </div>


    <div class="col-md-4">
        <div class="form-group">
            <label>&nbsp;</label><br />
            <button class="btn btn-primary" type="submit" id="submitForm">Submit</button>
            {{-- <button class="btn btn-primary" type="submit" id="submit">Submit</button> --}}

            <span id="processingTextSubmit" style="display: none;">Processing...</span>
        </div>
    </div>
    </div>
    </div>
</form>



@push('scripts')
<script>
    function addContactRow() {
        const rowId = generateUUID(); // Generate a unique ID for the row
        const row = `
    <div class="row form-row" id="${rowId}">
        <div class="col-md-3">
            <div class="form-group">
                <input type="text" class="form-control" name="cnt_name[]" placeholder="Name">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <input type="text" class="form-control" name="cnt_desig[]" placeholder="Designation">
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <input type="text" class="form-control" name="cnt_contactno[]" placeholder="ContactNo">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <input type="text" class="form-control" name="cnt_email[]" placeholder="Email">
            </div>
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-danger" onclick="removeRow('${rowId}')">X</button>
        </div>
    </div>
    `;
        $("#contact-input-row").append(row);
    }

    function removeGSTAddressesRow(rowId) {
        $("#" + rowId).remove();
    }

    //--------------------------------------13-11-2024---------------------------------------------------------------


    $(document).ready(function() {
        $('#sales-name-field').hide();
        $("#customer_id").select2({

            ajax: {
                url: public_path + "/get-customer-search"
                , dataType: 'json'
                , delay: 250
                , data: function(params) {
                    return {
                        search: params.term
                    };
                }
                , processResults: function(data, params) {
                    $('#individualCustomerGroup').show();
                    $('#CustomerFormFields').show();

                    if (data.length === 0) {
                        data.push({
                            id: params.term
                            , text: params.term
                        , });
                    }

                    return {
                        results: data
                    };
                }
            }
            , cache: true
            , placeholder: 'Search for a Customer...'
            , allowClear: true
            , minimumInputLength: 3
        });

        // Call customerSection function when #customer_id select changes
      //  $('#customer_id').on('change', customerSection);

         toggleSalesNameField();

            $('#customer_id').on('change', toggleSalesNameField);
    });


function toggleSalesNameField() {
    var customerId = $('#customer_id').val();
    if (customerId === '' || customerId === null) {
        $('.sales-name-field').hide();
    } else {
        $('.sales-name-field').show();
    }
}

function customerSection() {
    var customerId = $('#customer_id').val();
    var customerText = $('#customer_id option:selected').text();

    console.log('Selected Customer Text:', customerText);

    var customerName = customerText.trim();

    console.log('Customer Name:', customerName);

    $('#customer_name').val(customerName);

    // Clear existing customer data
    $('#address').empty();
    $('#address_shipto').empty();
    $('#contact').empty();
    $('#sales_name').val('');
    $('#payment_term').val('');
    $('#customer_code').val('');
    $('#customer_webid').val('');
    $('#customer_commonname').val('');

    if (customerId !== '') {
        // Fetch existing customer data
        $.ajax({
            url: public_path + '/get-customer-addresses-contacts/' + customerId,
            type: "GET",
            dataType: "json",
            success: function(data) {
                // Fill form fields with existing customer data
                $('#address').append('<option value="">Select BillTo</option>');
                $('#contact').append('<option value="">Select Contact</option>');
                $('#address_shipto').append('<option value="">Select ShipTo</option>');

                $.each(data.addresses, function(key, value) {
                    $('#address').append('<option value="' + value.id + '">' +
                        (value.street || '') + ' ' +
                        (value.city || '') + ' ' +
                        (value.state || '') + ' ' +
                        (value.country || '') + '-' +
                        (value.zip_code || '') +
                        '</option>');
                });

                $.each(data.addresses_shipto, function(key, value) {
                    $('#address_shipto').append('<option value="' + value.id + '">' +
                        (value.street || '') + ' ' +
                        (value.city || '') + ' ' +
                        (value.state || '') + ' ' +
                        (value.country || '') + '-' +
                        (value.zip_code || '') +
                        '</option>');
                });

                $.each(data.contacts, function(key, value) {
                    $('#contact').append('<option value="' + value.id + '">' +
                        (value.name || '') + ' ' +
                        (value.cellular || '') +
                        '</option>');
                });

                $('#sales_name').val(data.sales_emp_name);
                $('#sales-name-field').hide();


                if (data.sales_emp_name === "-No Sales Employee-") {
                    alert('No sales employee is assigned to this customer.');
                    $('#sales-name-field').hide();
                    $('#individualCustomerGroup').hide();
                } else {
                    alert(data.sales_emp_name + ' Sales employee is assigned');
                    $('#individualCustomerGroup').hide();
                    //$('#sales-name-field').hide();

                  //  alert('No sales employee is assigned to this customer.');
                    $('#sales-name-field').show();

                }

                $('#payment_term').val(data.payment_term);
                $('#customer_code').val(data.card_code);
                $('#customer_webid').val(data.web_id);
                $('#customer_commonname').val(data.u_trpbpnm);
            }
        });
    }
}

    function getLocationByZipcodeNumber() {
        var zip_code = $('#zip_code').val();

        if (zip_code.length != 6) {
            alert('Invalid Pincode, Enter 6 digit')
            return;
        }

        $.ajax({
            url: public_path + '/get-location-zipcode/' + zip_code
            , type: "GET"
            , dataType: "json"
            , success: function(res) {
                if (res.status == 0) {
                    alert(res.message);
                } else if (res.status == 1) {
                    console.log('location details', res)
                    $('#country').val(res.country).trigger('change');
                    defaultContactStateSection(res.state)
                    $('#state').val(res.state).trigger('change');

                    $('#new_city').val(res.district)

                }
            }
        });

    }

    function getLocationByZipcodeNumberBilling() {
        var zip_code = $('#zip_code_billing').val();

        // Check if the zip code is a 6-digit number
        if (zip_code.length !== 6) {
            alert('Invalid Pincode, Enter 6 digits');
            return;
        }

        // AJAX request to fetch location details
        $.ajax({
            url: public_path + '/get-location-zipcode/' + zip_code
            , type: "GET"
            , dataType: "json"
            , success: function(res) {
                if (res.status === 0) {
                    // Display error message if location details are not found
                    alert(res.message);
                } else if (res.status === 1) {
                    console.log('Location details received:', res);

                    // Populate the form fields based on the response
                    $('#country_billing').val(res.country).trigger('change');
                    defaultContactStateSectionBilling(res.state)
                    $('#state_billing').val(res.state).trigger('change');
                    $('#new_city_billing').val(res.district);
                }
            }
            , error: function(err) {
                console.error('Error fetching location details:', err);
                alert('Failed to fetch location details. Please try again.');
            }
        });
    }

    $("#customer_create_form").validate({
        errorClass: "state-error"
        , validClass: "state-success"
        , errorElement: "em"
        , ignore: [],

        rules: {
            category: {
                required: true
            },
            email: {
                required: true
                , email: true
            },
            sales_emp_name: {
                required: true
            },

        },

        messages: {
            category: {
                required: 'This field is required.'
            },
            email: {
                required: 'Email is required.'
                , email: 'Please enter a valid email address.'
            },
            sales_emp_name: {
                required: 'Sales Employee is required.'
            },

        },

        submitHandler: function(form) {
            if (!confirm('Are you sure to Create New Customer?')) {
                return false;
            }

            $('#processingTextSubmit').show();

            $.ajax({
                url: public_path + '/store-customers'
                , method: 'post'
                , data: new FormData(form)
                , dataType: 'json'
                , async: false
                , cache: false
                , processData: false
                , contentType: false
                , success: function(result) {
                    $('#processingTextSubmit').hide();
                    if (result.success == 1) {
                        Swal.fire({
                            icon: 'success'
                            , title: result.message
                            , showConfirmButton: true
                        , });

                    } else {
                        Swal.fire({
                            icon: 'warning'
                            , title: result.message
                            , showConfirmButton: true
                        , });
                        location.reload();
                    }
                }
                , error: function(error) {
                    $('#processingTextSubmit').hide();
                    var error_status = error.responseText;
                    alert(error_status.message);
                }
            });
        }
    });
function EnableOtherLead()
{
    var lead_val = $('#lead_source').val();
    if(lead_val == "other")
    {
      $('#define_new').show();
    }

}
function toggleBillingAddress(sameAsShipping) {
    if (sameAsShipping) {
        $('#adress_type_billing').val($('#adress_type').val()).prop('disabled', true);
        $('input[name="gst_number_billing"]').val($('input[name="gst_number"]').val()).prop('disabled', true);
        $('textarea[name="street_billing"]').val($('textarea[name="street"]').val()).prop('disabled', true);
        $('#country_billing').val($('#country').val()).prop('disabled', true);
        defaultContactStateSectionBilling($('#state').val());
        $('#state_billing').val($('#state').val()).prop('disabled', true);
        $('input[name="new_city_billing"]').val($('input[name="new_city"]').val()).prop('disabled', true);
        $('input[name="zip_code_billing"]').val($('input[name="zip_code"]').val()).prop('disabled', true);

        $('#billing-address-section').show();

        $('#adress_type, input[name="gst_number"], textarea[name="street"], #country, #state, input[name="new_city"], input[name="zip_code"]').on('change', function() {
            if ($('input[name="billing_same_as_shipping"]:checked').val() === "1") {
                toggleBillingAddress(true);
            }
        });
    } else {
        $('#billing-address-section').find('input, select, textarea').val('').prop('disabled', false);
        $('#billing-address-section').show();
    }
}

function defaultContactStateSectionBilling(selectedState = '') {
    var countryID = $('#country_billing').val();
    if (countryID) {
        $.ajax({
            url: public_path + '/states/' + countryID,
            type: "GET",
            dataType: "json",
            success: function(data) {
                $('#state_billing').empty();
                $('#state_billing').append('<option value="">Select State</option>');
                $.each(data, function(key, value) {
                    $('#state_billing').append('<option value="' + value.name + '">' + value.name + '</option>');
                });
                $('#state_billing').val(selectedState).trigger('change');
            }
        });
    } else {
        $('#state_billing').empty();
    }
}

$(document).ready(function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#gst_number').on('input', function() {
        const gstNumber = $(this).val().trim();
        console.log('GST Number:', gstNumber);

        if (gstNumber.length === 15) {
            //console.log('Sending AJAX request...');

            $.ajax({
               url: "{{ url('verify-gst-number') }}",
               type: 'POST',
               data: {
                   gst_number: gstNumber
               },
              success: function(response) {

                $('#customer_name').val(response.original.gstInData.TradeName);
                $('#customer_id').html(`<option value="${response.original.gstInData.TradeName}" selected>${response.original.gstInData.TradeName}</option>`);
                //$('#street').val(response.original.gstInData.AddrSt || response.original.gstInData.AddrFlno);
                $('#street').val(`${response.original.gstInData.AddrLoc},${response.original.gstInData.AddrSt}, ${response.original.gstInData.AddrFlno},${response.original.gstInData.AddrBno},${response.original.gstInData.AddrBnm}`);
                //$('#state').val(response.original.postalData.state);
                $('#state').append(`<option value="${response.original.postalData.state}" selected>${response.original.postalData.state}</option>`);
                //$('#country').val(response.original.postalData.country);
                $('#country').append(`<option value="${response.original.postalData.country}" selected>${response.original.postalData.country}</option>`);

                $('#new_city').val(response.original.postalData.district);
                $('#zip_code').val(response.original.gstInData.AddrPncd);

                   console.log('Response:', response);
                   alert(response.original.message);
               },
               error: function(xhr, status, error) {
                   console.log('Error:', xhr.responseText);
                   alert('GST verification failed. Please try again.');
               }
            });
        }
    });
});

//-----------22-05-2025-----------
$(document).ready(function() {
            $('#solution_architect_name').change(function() {
                if ($(this).val() === 'add_new') {
                    $('#define_new_container').show();
                } else {
                    $('#define_new_container').hide();
                }
            });
        });

        $(document).ready(function() {
            $('#oem_list').on('change', function() {
                if ($(this).val() === 'Others') {
                    $('#solution_architect_name').prop('disabled', true);
                } else {
                    $('#solution_architect_name').prop('disabled', false);
                }
            });
        });


</script>
@endpush
