@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">
                    New Price Request
                    <a href="{{ url('price-requests') }}" class="btn btn-secondary btn-sm float-end">
                        <i class="ti-arrow-left"></i>&nbsp;Back
                    </a>
                </h4>

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ url('store-price-request') }}" id="priceRequestForm">
                    @csrf

                    <div class="row mb-2">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Sales Employee</label>
                                <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>Remarks</label>
                                <textarea name="remarks" class="form-control" rows="1" placeholder="Optional remarks...">{{ old('remarks') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <h5>Items</h5>
                    <small class="text-muted">Search item code from list. If not found, type the code and press Enter, then enter description manually. A new row is added automatically.</small>

                    <div class="table-responsive mt-3">
                        <table class="table table-bordered" id="itemsTable">
                            <thead class="table-primary">
                                <tr>
                                    <th width="25%">Item Code <span class="text-danger">*</span></th>
                                    <th width="45%">Item Description <span class="text-danger">*</span></th>
                                    <th width="15%">Qty <span class="text-danger">*</span></th>
                                    <th width="15%">Price <span class="text-danger">*</span></th>
                                </tr>
                            </thead>
                            <tbody id="itemsBody">
                                <tr class="item-row">
                                    <td>
                                        <select name="item_code[]" class="form-control item-code-select" required></select>
                                    </td>
                                    <td>
                                        <input type="text" name="item_description[]" class="form-control item-desc" required
                                            placeholder="Item description" value="">
                                    </td>
                                    <td>
                                        <input type="number" name="qty[]" class="form-control" required min="0.01"
                                            step="0.01" value="1">
                                    </td>
                                    <td>
                                        <input type="number" name="price[]" class="form-control" required min="0"
                                            step="0.01" value="" placeholder="0.00">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">Submit Price Request</button>
                        <a href="{{ url('price-requests') }}" class="btn btn-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        function buildRowHtml() {
            return `
                <tr class="item-row">
                    <td>
                        <select name="item_code[]" class="form-control item-code-select"></select>
                    </td>
                    <td>
                        <input type="text" name="item_description[]" class="form-control item-desc"
                            placeholder="Item description" value="">
                    </td>
                    <td>
                        <input type="number" name="qty[]" class="form-control" min="0.01" step="0.01" value="1">
                    </td>
                    <td>
                        <input type="number" name="price[]" class="form-control" min="0" step="0.01" placeholder="0.00">
                    </td>
                </tr>`;
        }

        function initItemCodeSelect($element) {
            $element.select2({
                ajax: {
                    url: public_path + '/price-request-item-search',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term || ''
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                },
                tags: true,
                placeholder: 'Search or type item code...',
                allowClear: true,
                minimumInputLength: 1,
                width: '100%',
                createTag: function(params) {
                    var term = $.trim(params.term);
                    if (term === '') {
                        return null;
                    }
                    return {
                        id: term,
                        text: term,
                        item_desc: '',
                        isNew: true
                    };
                }
            }).on('select2:select', function(e) {
                var selected = e.params.data;
                var $row = $(this).closest('tr');
                var $desc = $row.find('.item-desc');

                if (selected.item_desc) {
                    $desc.val(selected.item_desc);
                } else if (selected.isNew) {
                    $desc.val('').attr('placeholder', 'Enter description manually');
                    $desc.focus();
                }

                ensureEmptyLastRow();
            }).on('select2:clear', function() {
                $(this).closest('tr').find('.item-desc').val('');
            });
        }

        function ensureEmptyLastRow() {
            var $lastRow = $('#itemsBody .item-row:last');
            var lastVal = $lastRow.find('.item-code-select').val();
            if (lastVal) {
                $('#itemsBody').append(buildRowHtml());
                initItemCodeSelect($('#itemsBody .item-row:last .item-code-select'));
            }
        }

        initItemCodeSelect($('#itemsBody .item-code-select'));

        $('#priceRequestForm').on('submit', function() {
            $('#itemsBody .item-row').each(function() {
                var code = $(this).find('.item-code-select').val();
                if (!code) {
                    $(this).find('select, input').removeAttr('required');
                } else {
                    $(this).find('.item-desc').attr('required', true);
                    $(this).find('input[name="qty[]"]').attr('required', true);
                    $(this).find('input[name="price[]"]').attr('required', true);
                }
            });
        });
    });
</script>
@endpush
