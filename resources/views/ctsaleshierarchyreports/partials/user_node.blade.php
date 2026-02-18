@php
    $hasChildren = isset($user['children']) && count($user['children']) > 0;
@endphp

<tr id="user-{{ $user['id'] }}" class="{{ $parent_id ? 'child-of-' . $parent_id : '' }}"
    style="{{ $parent_id ? 'display:none;' : '' }}">

    <td>
        @if ($hasChildren)
            <button class="toggle-btn" data-target="{{ $user['id'] }}">+</button>
        @else
            &nbsp;
        @endif
    </td>

    <td style="font-size:15px;">{{ $user['id'] }}</td>
    <td style="font-size:15px;">{{ $user['name'] }}</td>

    <td style="font-size:15px;">
        {{ indian_number_format($user['individual_sales'] ?? 0, 2) }}
    </td>

    <td style="font-size:15px;">
        {{ indian_number_format($user['cumulative_sales'] ?? 0, 2) }}
    </td>

    <td style="font-size:15px;">
        {{ indian_number_format($user['top_line_target'] ?? 0, 2) }}
    </td>

    <td style="font-size:15px;">
        {{ indian_number_format($user['bottom_line_target'] ?? 0, 2) }}
    </td>

    <td style="font-size:15px;">
        {{ indian_number_format($user['bottom_individualSales'] ?? 0, 2) }}
    </td>

    <td style="font-size:15px;">
        {{ indian_number_format($user['bottom_cumulativeSales'] ?? 0, 2) }}
    </td>

</tr>

@if ($hasChildren)
    @foreach ($user['children'] as $child)
        @include('ctsaleshierarchyreports.partials.user_node', [
            'user' => $child,
            'level' => $level + 1,
            'parent_id' => $user['id'],
        ])
    @endforeach
@endif
