@extends('layouts.app')

@section('content')
    <table class="table" id="hierarchy-table" border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th></th>
                <th>ID</th>
                <th>Name</th>
                <th>Individual Sales</th>
                <th>Cumulative Sales</th>
                <th>Top Line</th>
                <th>Bottom Line</th>
                <th>Bottom Line Individual Sales</th>
                <th>Bottom Line Cumulative Sales</th>
                
            </tr>
        </thead>
        <tbody>
            @foreach($hierarchy as $user)
                @include('ctsaleshierarchyreports.partials.user_node', [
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
        // Initially hide all child rows
        $('[class^="child-of-"]').hide();

        // Event listener for toggle button
        $('.toggle-btn').on('click', function () {
            const target = $(this).data('target'); // Get the user ID from the button's data-target
            const children = $(`.child-of-${target}`); // Select all child rows of this user
            const isVisible = children.is(':visible'); // Check if the children are currently visible

            if (isVisible) {
                children.hide(); // Hide the child rows
                $(this).text('+'); // Change the button text to "+"
            } else {
                children.show(); // Show the child rows
                $(this).text('-'); // Change the button text to "-"
            }
        });
    });
</script>
@endpush
