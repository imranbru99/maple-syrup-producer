@extends('layouts.app')
@section('title', 'Contact Sapstone')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (802) 555-0142, WhatsApp, or send a note — Stowe, VT crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (802) 555-0142</p>
                <p><strong>Email:</strong> hello@sapstonesugarbush.example</p>
                <p><strong>Address:</strong> 88 Main Street, Suite 12, Stowe, VT 05672</p>
                <p><strong>Hours:</strong> Boil season Feb–Apr dawn–dusk · Farm shop Fri–Sun 10am–4pm</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
