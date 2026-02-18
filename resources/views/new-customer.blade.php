@extends('layouts.app')
@section('content')
<div class="content-wrapper new-customer">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">New Customer</h4>
            <div class="row">
                <div class="col-md-12">
                    <!-- MainContent Col-12 -->


                    {{-- <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade active show" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                            @include('inc-individual-new-customer')
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            @include('inc-company-new-customer')
                        </div>

                    </div> --}}

                    <div class="tab-content" id="pills-tabContent">
    <!-- Individual Customer Tab (set as active by default) -->
    <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
        @include('inc-individual-new-customer')
    </div>

    <!-- Company Customer Tab -->
    <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
        @include('inc-company-new-customer')
    </div>
</div>



                    <div class="form-page">

                    </div> <!-- Card Body -->
                </div> <!-- MainContent Col-12 -->
            </div>
        </div>
    </div>
</div>
@endsection


@push('scripts')
<script>
    $(document).ready(function() {


        // Handle radio button change


        // Handle search button click
      $(document).ready(function () {
    // Show indCustomerCreationGroup by default on page load
    $('#indCustomerCreationGroup').show();
    $('#individualCustomerGroup').show();

    
    $('#result').hide();

    $('#searchContact').on('click', function () {
        let contactNumber = $('#contactNumber').val(); // This can be empty

        // Show the processing text and make the AJAX call regardless of the contact number
        $('#processingText').show();
        $.ajax({
            url: '{{ route('search.customer.contactno') }}',
            method: 'GET',
            data: {
                contactNumber: contactNumber // Send empty if not provided
            },
            success: function (response) {
                $('#processingText').hide();
                $('#result').empty();

                if (response.customers && response.customers.length > 0) {
                    $('#indCustomerCreationGroup').hide(); // Hide if customers are found
                    $('#result').show();

                    let table = `
                        <p class="text-success">${contactNumber || 'N/A'} - Contact number exists.</p>
                        <table class="table table-bordered result">
                        <thead>
                            <tr>
                                <th>WebId</th>
                                <th>DB Name</th>
                                <th>Customer Code</th>
                                <th>Customer Name</th>
                                <th>CommonName</th>
                                <th>SaleEmpName</th>
                            </tr>
                        </thead>
                        <tbody>`;
                    response.customers.forEach(customer => {
                        table += `<tr>
                            <td><a href="${public_path}/sap-webid-customer-companies/${customer.web_id}">${customer.web_id}</a></td>
                            <td>${customer.db_name}</td>
                            <td>${customer.card_code}</td>
                            <td>${customer.card_name}</td>
                            <td>${customer.u_trpbpnm}</td>
                            <td>${customer.sales_emp_name}</td>
                        </tr>`;
                    });
                    table += `<tr> <td align="right" colspan="6"><button onclick="openConfirmModal()" class="btn btn-primary">Still Do you want to Continue?</button></td> </tr></tbody></table>`;
                    $('#result').append(table);
                } else {
                    // Show indCustomerCreationGroup if no customers found
                    $('#indCustomerCreationGroup').show();
                    $('#cntnodisp').html(contactNumber || 'N/A');
                }
            },
            error: function (error) {
                $('#processingText').hide();
                alert("An error occurred. Please try again.");
            }
        });
    });
});


      $(document).ready(function () {
    // Show customer_create_form by default on page load
    $('#customer_create_form').show();

    $('#searchGST').on('click', function () {
        let GstNumber = $('#gstNumber').val();
        if (!GstNumber) {
            alert('Enter a GST Number');
            return;
        }
        if (GstNumber.length < 10) {
            alert('Minimum 10 letters required');
            return;
        }

        $('#processingTextGST').show();
        $.ajax({
            url: '{{ route('search.customer.gstin') }}',
            method: 'GET',
            data: {
                gstNumber: GstNumber
            },
            success: function (response) {
                $('#resultGST').show();
                $('#processingTextGST').hide();
                let resultDiv = $('#resultGST');
                resultDiv.empty();

                if (response.customers && response.customers.length > 0) {
                    let table = `
                        <p class="text-success">Customer exists.</p>
                        <table class="table table-bordered result">
                            <thead>
                                <tr>
                                    <th>WebId</th>
                                    <th>Customer Code</th>
                                    <th>Customer Name</th>
                                    <th>DB Name</th>
                                    <th>SaleEmpName</th>
                                </tr>
                            </thead>
                            <tbody>`;
                    response.customers.forEach(customer => {
                        table += `<tr>
                            <td>${customer.web_id}</td>
                            <td>${customer.card_code}</td>
                            <td><a href="${public_path}/sap-webid-customer-companies/${customer.id}">${customer.card_name}</a></td>
                            <td>${customer.db_name}</td>
                            <td>${customer.sales_emp_name}</td>
                        </tr>`;
                    });
                    table += `</tbody></table>`;
                    resultDiv.append(table);
                } else {
                    // Populate customer creation form with GST data
                    if (response.gstInStatus) {
                        let gstInData = response.gstInData;
                        let postalData = response.postalData;

                        $('#gst_card_name').val(gstInData.TradeName);
                        $('#gst_street').val(gstInData.AddrBno + ' ' + gstInData.AddrSt);
                        $('#gst_zip_code').val(gstInData.AddrPncd);
                        $('#gst_status').val(gstInData.Status);
                        $('#gst_country').val(postalData.country).trigger('change');
                        $('#new_gst_city').val(postalData.district);
                        defaultGSTStateSection(postalData.state);
                        $('#gst_state').val(postalData.state).trigger('change');

                        $('#gst_state').on('change', function () {
                            // Call the city section function after the state change
                            defaultGSTCitySection(postalData.district);
                        });
                    }

                    $('#gstnodisp').html(GstNumber);
                    $('#companyCustomerCreationGroup').show();
                }
            }
        });
    });
});

        $("#customer_create_form_newpage").validate({
            errorClass: "state-error"
            , validClass: "state-success"
            , errorElement: "em"
            , ignore: []
            , rules: {
             },
             messages: {
                
             },
             submitHandler: function(form) {
                if (!confirm('Are you sure to Create New Customer?'))
                    return false;

                $('#processingTextSubmit').show();
                $.ajax({
                    url: public_path + '/store-new-customer'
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
                            location.reload();
                        } else {
                            Swal.fire({
                                icon: 'warning'
                                , title: result.message
                                , showConfirmButton: true
                            , });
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



        $('form#gst_customer_create_form').on('submit', function(event) {
            // adding rules for inputs with class 'required'


            // test if form is valid
            if ($('form#gst_customer_create_form').validate().form()) {
                if (!confirm('Are you sure to Create New Customer via GSTIN?'))
                    return false;

                $.ajax({
                    url: public_path + '/store-new-company-customer'
                    , method: 'post'
                    , data: new FormData($("#gst_customer_create_form")[0])
                    , dataType: 'json'
                    , async: false
                    , cache: false
                    , processData: false
                    , contentType: false
                    , success: function(result) {

                        if (result.success == 1) {

                            Swal.fire({
                                type: 'success'
                                , title: result.message
                                , showConfirmButton: true,
                                // timer: 1500
                            });
                            window.location.href = public_path + '/new-customer';

                        } else {
                            Swal.fire({
                                type: 'warning'
                                , title: result.message
                                , showConfirmButton: true,
                                // timer: 1500
                            });
                            // swal("Error", result.message, "warning");
                        }
                    }
                    , error: function(error) {
                        if (error) {
                            var error_status = error.responseText;
                            console.log(error_status.message);
                            alert('Internal Server Error! Try again');
                        }
                    }
                });
            } else {
                // prevent default submit action
                event.preventDefault();
                console.log("not valid");
            }
        })

        // set handler for addInput button click
        $("#addInput").on('click', addInput);

        // initialize the validator
        $('form#gst_customer_create_form').validate();

    });

    $(document).ready(function() {
        // $('#country').change(function() {
        //     var countryID = $(this).val();
        //     if (countryID) {
        //         $.ajax({
        //             url: public_path + '/states/' + countryID,
        //             type: "GET",
        //             dataType: "json",
        //             success: function(data) {
        //                 $('#state').empty();
        //                 $('#state').append('<option value="">Select State</option>');
        //                 $.each(data, function(key, value) {
        //                     $('#state').append('<option value="' + value.name + '">' +
        //                         value.name + '</option>');
        //                 });
        //             }
        //         });
        //     } else {
        //         $('#state').empty();
        //         $('#city').empty();
        //     }
        // });

        $('#state').change(function() {
            var stateID = $(this).val();
            if (stateID) {
                $.ajax({
                    url: public_path + '/cities/' + stateID
                    , type: "GET"
                    , dataType: "json"
                    , success: function(data) {
                        $('#city').empty();
                        $('#city').append('<option value="">Select City</option>');
                        $.each(data, function(key, value) {
                            $('#city').append('<option value="' + value.name + '">' +
                                value.name + '</option>');
                        });
                    }
                });
            } else {
                $('#city').empty();
            }
        });


        $('#gst_state').change(function() {
            var stateID = $(this).val();
            if (stateID) {
                $.ajax({
                    url: public_path + '/cities/' + stateID
                    , type: "GET"
                    , dataType: "json"
                    , success: function(data) {
                        $('#gst_city').empty();
                        $('#gst_city').append('<option value="">Select City</option>');
                        $.each(data, function(key, value) {
                            $('#gst_city').append('<option value="' + value.name + '">' +
                                value.name + '</option>');
                        });
                        $('#gst_city').val('');
                    }
                });
            } else {
                $('#gst_city').empty();
                $('#gst_city').append('<option value="">Select City</option>');
            }
        });


    });

    // defaultContactStateSection

    function defaultContactStateSection(selectedState = '') {
        var countryID = $('#country').val();
        if (countryID) {
            $.ajax({
                url: public_path + '/states/' + countryID
                , type: "GET"
                , dataType: "json"
                , success: function(data) {
                    $('#state').empty();
                    $('#state').append('<option value="">Select State</option>');
                    $.each(data, function(key, value) {
                        $('#state').append('<option value="' + value.name + '">' +
                            value.name + '</option>');
                    });

                    $('#state').val(selectedState).trigger('change');
                }
            });
        } else {
            $('#state').empty();
            $('#city').empty();
        }
    }

    function defaultGSTStateSection(selectedState = '') {
        var countryID = $('#gst_country').val();
        if (countryID) {
            $.ajax({
                url: public_path + '/states/' + countryID
                , type: "GET"
                , dataType: "json"
                , success: function(data) {
                    $('#gst_state').empty();
                    $('#gst_state').append('<option value="">Select State</option>');
                    $.each(data, function(key, value) {
                        $('#gst_state').append('<option value="' + value.name + '">' +
                            value.name + '</option>');
                    });

                    $('#gst_state').val(selectedState).trigger('change');
                }
            });
        } else {
            $('#gst_state').empty();
            $('#gst_city').empty();
        }
    }

    $(document).ready(function() {

        // State Selection
        $(document).on('change', '.gst_addtl_state', function() {

            let stateID = $(this).val();
            let parentContainer = $(this).parent().parent().parent();

            if (stateID) {
                $.ajax({
                    url: public_path + '/cities/' + stateID
                    , type: "GET"
                    , dataType: "json"
                    , success: function(data) {
                        parentContainer.find('.gst_addtl_city').empty();
                        parentContainer.find('.gst_addtl_city').append('<option value="">Select City</option>');
                        $.each(data, function(key, value) {
                            parentContainer.find('.gst_addtl_city').append('<option value="' + value.name + '">' +
                                value.name + '</option>');
                        });
                        parentContainer.find('.gst_addtl_city').val('');
                    }
                });
            } else {
                parentContainer.find('.gst_addtl_city').empty();
                parentContainer.find('.gst_addtl_city').append('<option value="">Select City</option>');
            }
        });

        // Country Selection
        $(document).on('change', '.gst-addtl-country', function() {

            let selectedCountry = $(this).val();
            let parentContainer = $(this).parent().parent().parent();
            if (selectedCountry) {
                $.ajax({
                    url: public_path + '/states/' + selectedCountry
                    , type: "GET"
                    , dataType: "json"
                    , success: function(data) {
                        parentContainer.find('.gst_addtl_state').empty();
                        parentContainer.find('.gst_addtl_state').append('<option value="">Select State</option>');
                        $.each(data, function(key, value) {
                            parentContainer.find('.gst_addtl_state').append('<option value="' + value.name + '">' +
                                value.name + '</option>');
                        });

                    }
                });
            } else {
                parentContainer.find('.gst_addtl_state').empty();
                parentContainer.find('.gst_addtl_city').empty();
            }

        });

    });


    function defaultAddressGSTStateSection() {

    }


    function defaultContactCitySection(selectedCity = '') {
        var stateID = $('#state').val();
        if (stateID) {
            $.ajax({
                url: public_path + '/cities/' + stateID
                , type: "GET"
                , dataType: "json"
                , success: function(data) {
                    // console.log('city data',data )
                    $('#city').empty();
                    $('#city').append('<option value="">Select City</option>');
                    $.each(data, function(key, value) {
                        $('#city').append('<option value="' + value.name + '">' +
                            value.name + '</option>');
                    });
                    $('#city').val(selectedCity);
                }
            });
        } else {
            $('#city').empty();
        }
    }

    function defaultGSTCitySection(selectedCity = '') {
        var stateID = $('#gst_state').val();
        if (stateID) {
            $.ajax({
                url: public_path + '/cities/' + stateID
                , type: "GET"
                , dataType: "json"
                , success: function(data) {
                    // console.log('city data',data )
                    $('#gst_city').empty();
                    $('#gst_city').append('<option value="">Select City</option>');
                    $.each(data, function(key, value) {
                        $('#gst_city').append('<option value="' + value.name + '">' +
                            value.name + '</option>');
                    });
                    $('#gst_city').val(selectedCity);
                }
            });
        } else {
            $('#gst_city').empty();
        }
    }




    function getLocationByZipcode() {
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

                    // $('#state').on('change', function() {
                    //     defaultContactCitySection(res.district);
                    // });
                }
            }
        });

    }

</script>
<script type="text/javascript">
    $(document).ready(function() {
        $("#category").select2();
        $("#subcategory").select2();
        $("#sales_emp_name").select2();
        $("#country").select2();
        $("#state").select2();
        // $("#city").select2();

        $("#gst_category").select2();
        $("#gst_subcategory").select2();
        $("#gst_sales_emp_name").select2();
        $("#gst_country").select2();
        $("#gst_state").select2();
        $("#oem_list").select2();
        $("#solution_architect_name").select2();
        // $("#gst_city").select2();

    });

</script>
@endpush
