@extends('layouts.app')

@section('title', 'Contact User')

@section('content')
<style>
    body {
        margin: 0;
        padding: 0;
        background: #000; 
        font-family: Arial, sans-serif;
    }

    .contact-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .contact-container {
        width: 100%;
        max-width: 2000px;
        background: #111; 
        border-radius: 14px;
        padding: 4px 48px;
        box-shadow: 0 12px 28px rgba(0,0,0,.6);
        color: #fff;
    }

    .contact-title {
        text-align: center;
        font-size: 32px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 6px;
    }

    .divider {
        height: 3px;
        width: 60px;
        background: #6c48ff;
        border-radius: 999px;
        margin: 12px auto 18px;
    }

    .contact-subtitle {
        text-align: center;
        color: #aaa;
        font-size: 15px;
        margin-bottom: 28px;
    }

    .form-group { margin-bottom: 12px; }
    .form-label  { display:block; font-weight:600; margin-bottom:8px; color:#ccc; }
    .form-input, .form-textarea {
        width: 100%;
        border: 1px solid #333;
        background: #1a1a1a;
        border-radius: 8px;
        padding: 12px 14px;
        font-size: 15px;
        color: #fff;
        outline: none;
        transition: box-shadow .15s, border-color .15s;
    }
    .form-input:focus, .form-textarea:focus {
        border-color: #6c48ff;
        box-shadow: 0 0 0 4px rgba(108,72,255,.25);
    }
    .form-textarea { min-height: 140px; resize: vertical; }

    .btn-submit {
        width: 100%;
        border: none;
        padding: 14px 16px;
        font-weight: 700;
        font-size: 16px;
        color: #fff;
        border-radius: 10px;
        background: #6c48ff;
        cursor: pointer;
        transition: opacity .2s;
    }
    .btn-submit:hover { opacity: .9; }
</style>

<div class="contact-page">
    <div class="contact-container">
        <h1 class="contact-title">Lets get in touch</h1>
        <div class="divider"></div>
        <p class="contact-subtitle">
            Ready to start your next project with us? Send us a message and we will get back to you soon.
        </p>

        @if (session('success'))
            <div style="background:#14532d;color:#d1fae5;padding:10px 14px;border-radius:8px;margin-bottom:16px;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="background:#7f1d1d;color:#fecaca;padding:10px 14px;border-radius:8px;margin-bottom:16px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('contact.submit') }}">
            @csrf
            <input type="hidden" name="recipient_id" value="{{ $recipientUser->id }}">

            <div class="form-group">
                <label class="form-label" for="name">Full name</label>
                <input class="form-input" id="name" type="text" name="name"
                       value="{{ old('name', $recipientUser->name ?? '') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email address</label>
                <input class="form-input" id="email" type="email" name="email"
                       value="{{ old('email', $recipientUser->email ?? '') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="phone">Phone number</label>
                <input class="form-input" id="phone" type="text" name="phone" value="{{ old('phone') }}">
            </div>

            <div class="form-group">
                <label class="form-label" for="subject">Subject</label>
                <input class="form-input" id="subject" type="text" name="subject" value="{{ old('subject') }}">
            </div>

            <div class="form-group">
                <label class="form-label" for="message">Message</label>
                <textarea class="form-textarea" id="message" name="message" required>{{ old('message') }}</textarea>
            </div>

            <button class="btn-submit" type="submit">SEND MESSAGE</button>
        </form>
    </div>
</div>
@endsection
