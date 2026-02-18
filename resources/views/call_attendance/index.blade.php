@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="card mt-3">
            <div class="card-header">
                <div class="row w-100">
                    <div class="col-6">
                        <h2>Call Attendance Form</h2>
                    </div>
                    <div class="col-6 text-end">
                        <button id="btnCheckOut" class="btn btn-danger rounded-0 text-white ms-2">Check Out</button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row justify-content-center">
                        <div class="col-md-8">

                            <form id="attendanceForm">
                                @csrf

                                {{-- Customer Select2 --}}
                                <div class="form-group">
                                    <label>Customer</label>
                                    <select id="customer" name="customer_id" class="form-control">
                                        <option value="">Search Customer</option>
                                    </select>
                                    <small class="form-text text-muted">
                                        Start typing customer name
                                    </small>
                                </div>

                                {{-- Manual customer name (hidden initially) --}}
                                <div class="form-group" id="manualCustomerField" style="display:none;">
                                    <label>Enter Customer Name</label>
                                    <input type="text" class="form-control" name="manual_customer_name"
                                        id="manual_customer_name" placeholder="Enter customer name manually">
                                </div>

                                {{-- Hidden Location Fields --}}
                                <input type="hidden" name="latitude">
                                <input type="hidden" name="longitude">
                                <input type="hidden" name="address">
                                <input type="hidden" name="state">

                                {{-- Description --}}
                                <div class="form-group mt-3">
                                    <label>Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="description" id="description" required placeholder="Enter description..."></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary mt-3">Submit Attendance</button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            $(document).ready(function() {

                // Disable submit initially
                $('#attendanceForm button[type="submit"]').prop('disabled', true);

                // --------------------------------------------------------
                // 1. Customer Search Using Select2
                // --------------------------------------------------------
                $('#customer').select2({
                    placeholder: "Search customer...",
                    allowClear: true,
                    minimumInputLength: 2,
                    ajax: {
                        url: "{{ route('call-attendance.search-customers') }}",
                        dataType: 'json',
                        delay: 250,

                        data: function(params) {
                            return {
                                q: params.term
                            };
                        },

                        processResults: function(data) {

                            if (data.length === 0) {

                                // Show manual input
                                $('#manualCustomerField').show();

                                // Hide customer select field
                                $('#customer').closest('.form-group').hide();

                                // Show no-results message
                                if ($('#noCustomerMsg').length === 0) {
                                    $('#manualCustomerField').before(
                                        `<p id="noCustomerMsg" class="text-danger">
                                        No customer found — add manually
                                     </p>`
                                    );
                                }

                            } else {

                                // Remove message if exists
                                $('#noCustomerMsg').remove();

                                // Show customer select
                                $('#customer').closest('.form-group').show();

                                // Hide manual entry
                                $('#manualCustomerField').hide();
                            }

                            return {
                                results: data.map(function(item) {
                                    return {
                                        id: item.id,
                                        text: item.card_name
                                    };
                                })
                            };
                        }
                    }
                });

                // --------------------------------------------------------
                // 2. Enable/Disable Submit Button
                // --------------------------------------------------------
                function toggleSubmit() {
                    let selected = $('#customer').val();
                    let manual = $('#manual_customer_name').val();

                    if (selected || manual) {
                        $('#attendanceForm button[type="submit"]').prop('disabled', false);
                    } else {
                        $('#attendanceForm button[type="submit"]').prop('disabled', true);
                    }
                }

                // When select changes
                $('#customer').on('change', function() {

                    // If user clears selection → show manual field again
                    if (!$(this).val()) {
                        $('#manualCustomerField').show();
                    }

                    toggleSubmit();
                });

                // When user types manual customer name
                $('#manual_customer_name').on('keyup change', function() {
                    toggleSubmit();
                });

                // --------------------------------------------------------
                // 3. Form Submit + Location
                // --------------------------------------------------------
                $('#attendanceForm').submit(function(e) {
                    e.preventDefault();

                    if (!navigator.geolocation) {
                        alert("Your device does not support GPS.");
                        return;
                    }

                    navigator.geolocation.getCurrentPosition(function(position) {

                        let lat = position.coords.latitude;
                        let lng = position.coords.longitude;

                        $('input[name="latitude"]').val(lat);
                        $('input[name="longitude"]').val(lng);

                        $.get("https://nominatim.openstreetmap.org/reverse?format=json&lat=" + lat +
                            "&lon=" + lng,
                            function(data) {

                                $('input[name="address"]').val(data.display_name || "");

                                // Extract state if available from API response
                                if (data.address && data.address.state) {
                                    $('input[name="state"]').val(data.address.state);
                                } else {
                                    $('input[name="state"]').val(""); // fallback if missing
                                }

                                let formData = $('#attendanceForm').serialize();

                                $.post("{{ route('call-attendance.store') }}", formData, function(
                                    response) {

                                    if (response.success) {
                                        alert("Check-in recorded successfully.");
                                        location.reload();
                                        $('#attendanceForm')[0].reset();
                                        $('#customer').val(null).trigger('change');
                                        $('#attendanceForm button[type="submit"]').prop(
                                            'disabled', true);
                                    } else {
                                        alert("Error: " + response.message);
                                    }
                                });
                            }
                        );

                    }, function() {
                        alert("Please enable location services.");
                    });
                });

            });
        </script>
        <script>
            // ✅ Add this at the top: Laravel generates the correct full URL automatically
            const saveCheckinUrl = "{{ url('save-checkin') }}";

            function requestLocationAndSend(action) {
                if (!navigator.geolocation) {
                    alert('Geolocation is not supported by this browser.');
                    return;
                }

                navigator.geolocation.getCurrentPosition(function(position) {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;

                        // ✅ Use the correct URL here
                        fetch(saveCheckinUrl, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                },
                                body: JSON.stringify({
                                    action: action,
                                    latitude: lat,
                                    longitude: lng
                                })
                            })
                            .then(response => response.json())
                            .then(js => {
                                if (js.status) {
                                    let message = js.message;
                                    if (js.address) message += `\n📍 Location: ${js.address}`;
                                    if (js.checkin_time) message += `\n🕓 Time: ${js.checkin_time}`;
                                    alert(message);
                                } else {
                                    alert('❌ Error: ' + (js.message || 'Unknown error occurred'));
                                }
                            })
                            .catch(error => {
                                console.error('Network error:', error);
                                alert('Network error occurred.');
                            });
                    },
                    function(error) {
                        console.warn('Location access error:', error);
                        switch (error.code) {
                            case error.PERMISSION_DENIED:
                                alert("You denied location access. Please enable location.");
                                break;
                            case error.POSITION_UNAVAILABLE:
                                alert("Location information unavailable.");
                                break;
                            case error.TIMEOUT:
                                alert("Location request timed out.");
                                break;
                            default:
                                alert("An unknown error occurred while retrieving location.");
                                break;
                        }
                    }, {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    });
            }

            const btnCheckIn = document.getElementById('btnCheckIn');
            const btnCheckOut = document.getElementById('btnCheckOut');

            if (btnCheckIn) {
                btnCheckIn.addEventListener('click', () => requestLocationAndSend('checkin'));
            }

            if (btnCheckOut) {
                btnCheckOut.addEventListener('click', () => requestLocationAndSend('checkout'));
            }
        </script>
    @endsection
