@php
    $rowId = 'row-' . $user['id'];
    $parentClass = $parent_id ? 'child-of-row-' . $parent_id : '';
@endphp

<tr id="{{ $rowId }}" class="{{ $parentClass }}" data-level="{{ $level }}">
    <td>
        @if (!empty($user['children']))
            <span class="toggle-btn" data-target="{{ $rowId }}" style="cursor:pointer;">+</span>
        @endif
    </td>
    <td>{{ $user['id'] }}</td>
    <td style="padding-left: {{ $level * 20 }}px;">{{ $user['name'] }}</td>
    <td>{{ number_format($user['individual_due'], 2) }}</td>
    <td>{{ number_format($user['individual_overdue'], 2) }}</td>
    <td>{{ number_format($user['individual_total'], 2) }}</td>
    <td>{{ number_format($user['cumulative_due'], 2) }}</td>
    <td>{{ number_format($user['cumulative_overdue'], 2) }}</td>
    <td>{{ number_format($user['cumulative_total'], 2) }}</td>
</tr>

@if (!empty($user['children']))
    @foreach ($user['children'] as $child)
        @include('outstandingshierarchy.partials.user_node', [
            'user' => $child,
            'level' => $level + 1,
            'parent_id' => $user['id']
        ])
    @endforeach
@endif
