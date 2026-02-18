@php
    $rowId = 'row-' . $node['id'];
@endphp

<tr id="{{ $rowId }}" data-parent="{{ $parentId }}" class="{{ $parentId ? 'd-none' : '' }}">
    <td style="padding-left: {{ $level * 20 }}px;">
        @if(!empty($node['children']))
            <span class="toggle-node" data-target="{{ $rowId }}" style="cursor:pointer;">▶</span>
        @else
            &nbsp;&nbsp;
        @endif
        {{ $node['id'] }}
    </td>
    <td>{{ $node['name'] }}</td>
    <td>{{ indian_number_format($node['individual_sales'], 2) }}</td>
    <td>{{ indian_number_format($node['cumulative_sales'], 2) }}</td>
</tr>

@if (!empty($node['children']))
    @foreach ($node['children'] as $child)
        @include('partials.sales-node-collapsible', [
            'node' => $child,
            'level' => $level + 1,
            'parentId' => $rowId
        ])
    @endforeach
@endif
