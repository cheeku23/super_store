@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <main class="container content">
        <h2>Contact Us</h2>
        <p>Questions or help? Send us a message and we'll reply as soon as possible.</p>

        <form class="contact-form" action="{{ route('contact.submit') }}" method="post" aria-label="Contact form">
            @csrf

            @if(session('success'))
                <div class="card body"
                    style="background: #ecfdf5; padding: .75rem; border-radius:8px; margin-bottom:1rem; border: 1px solid #bbf7d0; color: #064e3b">
                    {{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="card body"
                    style="background: #fff1f2; padding: .75rem; border-radius:8px; margin-bottom:1rem; border: 1px solid #fecaca; color: #991b1b">
                    <ul style="margin:0;padding-left:1rem">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <label>
                Name
                <input type="text" name="name" value="{{ old('name') }}" required>
            </label>
            <label>
                Email
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>
            <label>
                Message
                <textarea name="message" rows="6" required>{{ old('message') }}</textarea>
            </label>
            <div>
                <button class="btn primary" type="submit">Send Message</button>
            </div>
        </form>
    </main>
@endsection