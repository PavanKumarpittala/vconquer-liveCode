@extends('layouts.app')

@section('content')
    <div class="container-fluid page-body-wrapper">
        <div class="main-panel">
            <div class="content-wrapper">
                <div class="row justify-content-center">
                    <div class="col-md-8 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Customer Registration</h4>
                                @if (session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif
                                <form class="forms-sample" action="{{ route('registration.store') }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="gst_number">GST Number</label>
                                                <input type="text" class="form-control" id="gst_number" name="gst_number"
                                                    placeholder="Enter GST Number" required>
                                                <button type="button" id="fetch_gst" class="btn btn-primary mt-2">Fetch GST
                                                    Details</button>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">Name</label>
                                                <input type="text" class="form-control" id="name" name="name"
                                                    placeholder="Name" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="email">Email</label>
                                                <input type="email" class="form-control" id="email" name="email"
                                                    placeholder="Email">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="phone">Phone</label>
                                                <input type="text" class="form-control" id="phone" name="phone"
                                                    placeholder="Phone">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="city">City</label>
                                                <input type="text" class="form-control" id="city" name="city"
                                                    placeholder="City" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="state">State</label>
                                                <input type="text" class="form-control" id="state" name="state"
                                                    placeholder="State" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="pincode">Pincode</label>
                                        <input type="text" class="form-control" id="pincode" name="pincode"
                                            placeholder="Pincode" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="gst_status">GST Status</label>
                                        <input type="text" class="form-control" id="gst_status" name="gst_status"
                                            readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="address">Address</label>
                                        <textarea class="form-control" id="address" name="address" rows="3" readonly></textarea>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="taxpayer_type">Tax Payer</label>
                                                <input type="text" class="form-control" id="taxpayer_type"
                                                    name="taxpayer_type" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="legal_name">Legal Name</label>
                                                <input type="text" class="form-control" id="legal_name" name="legal_name"
                                                    readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="pincode">Contact Person Name</label>
                                            <input type="text" class="form-control" id="contact_person_name"
                                                name="contact_person_name" placeholder="contact_person_name" required>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="pincode">Contact Email</label>
                                            <input type="text" class="form-control" id="contact_email"
                                                name="contact_email" placeholder="contact_email" required>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="contact_number">Contact Number</label>
                                            <input type="text" class="form-control" id="contact_number"
                                                name="contact_number" placeholder="contact_number" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary mr-2 mt-2">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#fetch_gst').click(function() {
                var gst = $('#gst_number').val();
                if (gst) {
                    $.ajax({
                        url: '{{ url('fetch-gst') }}/' + gst,
                        type: 'GET',
                        success: function(response) {
                            if (response.success) {
                                $('#name').val(response.data.name);
                                $('#email').val(response.data.email);
                                $('#phone').val(response.data.phone);
                                $('#city').val(response.data.city);
                                $('#state').val(response.data.state);
                                $('#pincode').val(response.data.pincode);
                                $('#gst_status').val(response.data.gst_status).css('color',
                                    'green');
                                $('#address').val(response.data.address);
                                $('#taxpayer_type').val(response.taxpayer_type);
                                $('#legal_name').val(response.full_gst_data.LegalName || '');
                                $('#gst_data').val(JSON.stringify(response.full_gst_data, null,
                                    2));
                            } else {
                                alert(response.message);
                            }
                        },
                        error: function() {
                            alert('Error fetching GST details');
                        }
                    });
                } else {
                    alert('Please enter GST Number');
                }
            });
        });
    </script>
@endsection
