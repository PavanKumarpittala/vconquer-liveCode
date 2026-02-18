@extends('layouts.app')

@section('content')
    <table class="table" id="hierarchy-table" border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th></th>
                <th>ID</th>
                <th>Name</th>
                <th>Individual Due</th>
                <th>Individual Over Due</th>
                <th>Individual Total Due</th>
                <th>Cumulative Due</th>
                <th>Cumulative Over Due</th>
                <th>Cumulative Total Due</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($hierarchy as $user)
                @include('outstandingshierarchy.partials.user_node', [
                    'user' => $user,
                    'level' => 0,
                    'parent_id' => null
                ])
            @endforeach
        </tbody>
    </table>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('[class^="child-of-"]').hide();

        $('.toggle-btn').on('click', function () {
            const target = $(this).data('target');
            const children = $(`.child-of-${target}`);
            const isVisible = children.is(':visible');

            if (isVisible) {
                hideChildren(target);
                $(this).text('+');
            } else {
                children.show();
                $(this).text('-');
            }
        });

        function hideChildren(parentId) {
            const children = $(`.child-of-${parentId}`);
            children.each(function () {
                const rowId = $(this).attr('id');
                $(this).hide();
                hideChildren(rowId);
                $(`.toggle-btn[data-target='${rowId}']`).text('+');
            });
        }
    });
</script>
@endpush
