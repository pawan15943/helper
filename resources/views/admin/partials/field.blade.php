{{-- params: name, label, value, type (text|textarea|plain|number|color|select|email|password|url), help, options (for select), class --}}
@php
    $type = $type ?? 'text';
    $val = old($name, $value ?? '');
@endphp
<div class="f {{ $class ?? '' }}">
  <label for="f_{{ $name }}">{{ $label }}</label>
  @if ($type === 'textarea' || $type === 'plain')
    <textarea id="f_{{ $name }}" name="{{ $name }}" rows="{{ $rows ?? 5 }}" @class(['plain' => $type === 'plain'])>{{ $val }}</textarea>
  @elseif ($type === 'select')
    <select id="f_{{ $name }}" name="{{ $name }}">
      @foreach ($options as $k => $v)<option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $v }}</option>@endforeach
    </select>
  @else
    <input id="f_{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ $type === 'password' ? '' : $val }}" @if (!empty($required)) required @endif>
  @endif
  @if (!empty($help))<span class="help">{{ $help }}</span>@endif
</div>
