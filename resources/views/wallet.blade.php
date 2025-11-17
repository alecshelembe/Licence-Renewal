@extends('layout')

@section('title', 'Wallet')

@section('content')
    <h2>Your Wallet Balance: R{{ Auth::user()->wallet_balance }}</h2>
    <form action="{{ route('wallet.topup') }}" method="POST">
        @csrf
        <label for="amount">Amount:</label>
        <input type="number" name="amount" min="1" required>

        <button type="submit" class="btn">Top Up</button>
    </form>
@endsection
