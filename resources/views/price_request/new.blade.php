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

                    <div class="row mb-1">
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="mb-0 small">Sales Employee</label>
                                <input type="text" class="form-control form-control-sm" value="{{ Auth::user()->name }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="mb-0 small">Remarks</label>
                                <textarea name="remarks" class="form-control form-control-sm" rows="1" placeholder="Optional remarks...">{{ old('remarks') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <h6 class="mb-1">Items</h6>
                    <small class="text-muted d-block mb-1">Search item code from list. If not found, type the code and press Enter, then enter description manually. A new row is added automatically.</small>

                    <div class="table-responsive mt-2">
                        <table class="table table-bordered table-sm mb-2" id="itemsTable">
                            <thead class="table-primary">
                                <tr>
                                    <th width="18%">Item Code <span class="text-danger">*</span></th>
                                    <th width="52%">Item Description <span class="text-danger">*</span></th>
                                    <th width="10%">Qty <span class="text-danger">*</span></th>
                                    <th width="12%">Price <span class="text-danger">*</span></th>
                                </tr>
                            </thead>
                            <tbody id="itemsBody">
                                <tr class="item-row">
                                    <td>
                                        <select name="item_code[]" class="form-control form-control-sm item-code-select" required></select>
                                    </td>
                                    <td>
                                        <textarea name="item_description[]" class="form-control form-control-sm item-desc" required
                                            rows="1" placeholder="Item description"></textarea>
                                    </td>
                                    <td>
                                        <input type="number" name="qty[]" class="form-control form-control-sm" required min="0.01"
                                            step="0.01" value="1">
                                    </td>
                                    <td>
                                        <input type="number" name="price[]" class="form-control form-control-sm" required min="0"
                                            step="0.01" value="" placeholder="0.00">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-2">
                        <button type="submit" class="btn btn-primary btn-sm">Submit Price Request</button>
                        <a href="{{ url('price-requests') }}" class="btn btn-light btn-sm">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<style>
    #itemsTable td,
    #itemsTable th {
        padding: 0.25rem 0.4rem;
        vertical-align: middle;
    }
    #itemsTable .item-desc {
        resize: none;
        overflow: hidden;
        white-space: pre-wrap;
        word-break: break-word;
        min-height: 31px;
        line-height: 1.4;
    }
    #itemsTable .select2-container .select2-selection--single {
        height: 31px;
    }
    #itemsTable .select2-selection__rendered {
        line-height: 29px;
    }
    #itemsTable .select2-selection__arrow {
        height: 29px;
    }
</style>
<script>
    $(document).ready(function() {
        function buildRowHtml() {
            return `
                <tr class="item-row">
                    <td>
                        <select name="item_code[]" class="form-control form-control-sm item-code-select"></select>
                    </td>
                    <td>
                        <textarea name="item_description[]" class="form-control form-control-sm item-desc"
                            rows="1" placeholder="Item description"></textarea>
                    </td>
                    <td>
                        <input type="number" name="qty[]" class="form-control form-control-sm" min="0.01" step="0.01" value="1">
                    </td>
                    <td>
                        <input type="number" name="price[]" class="form-control form-control-sm" min="0" step="0.01" placeholder="0.00">
                    </td>
                </tr>`;
        }

        function autoResizeDesc($el) {
            $el.each(function() {
                this.style.height = 'auto';
                this.style.height = this.scrollHeight + 'px';
            });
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
                autoResizeDesc($desc);

                ensureEmptyLastRow();
            }).on('select2:clear', function() {
                var $desc = $(this).closest('tr').find('.item-desc');
                $desc.val('');
                autoResizeDesc($desc);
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

        $(document).on('input', '.item-desc', function() {
            autoResizeDesc($(this));
        });

        $('#priceRequestForm').on('submit', function() {
            $('#itemsBody .item-row').each(function() {
                var code = $(this).find('.item-code-select').val();
                if (!code) {
                    $(this).find('select, input, textarea').removeAttr('required');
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
