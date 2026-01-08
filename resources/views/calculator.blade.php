@extends('layouts.app')
<link rel="stylesheet" href="{{ asset('css/calculator.css') }}">

@section('content')
<div class="container calc">
  <h2>Calculator</h2>

  <input type="text" id="display" readonly>

  <div class="keys">
    <button onclick="clearDisplay()">C</button>
    <button onclick="backspace()">←</button>
    <button onclick="append('/')">÷</button>
    <button onclick="append('*')">×</button>

    <button onclick="append('7')">7</button>
    <button onclick="append('8')">8</button>
    <button onclick="append('9')">9</button>
    <button onclick="append('-')">-</button>

    <button onclick="append('4')">4</button>
    <button onclick="append('5')">5</button>
    <button onclick="append('6')">6</button>
    <button onclick="append('+')">+</button>

    <button onclick="append('1')">1</button>
    <button onclick="append('2')">2</button>
    <button onclick="append('3')">3</button>

    <button class="equal" onclick="calculate()">=</button>

    <button onclick="append('0')">0</button>
    <button onclick="append('.')">.</button>
  </div>

  {{-- hidden form for backend --}}
  <form id="calcForm" method="POST" action="/calculator" style="display:none;">
      @csrf
      <input type="hidden" name="expression" id="expression">
  </form>

  {{-- backend error --}}
  @if($errors->any())
      <p style="color:red; text-align:center;">
          {{ $errors->first() }}
      </p>
  @endif

  {{-- result --}}
  @if(session('result'))
      <script>
          document.getElementById('display').value = "{{ session('result') }}";
      </script>
  @endif

</div>

<script>
let display = document.getElementById('display');

function append(val) {
    display.value += val;
}

function clearDisplay() {
    display.value = '';
}

function backspace() {
    display.value = display.value.slice(0, -1);
}

function calculate() {
    document.getElementById('expression').value = display.value;
    document.getElementById('calcForm').submit();
}
</script>
@endsection
