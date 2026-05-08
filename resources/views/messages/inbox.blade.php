@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Your Messages / Comments</h2>

    @if($comments->isEmpty())

        <p>No messages yet.</p>

    @else

        @foreach($comments as $comment)

            <div style="background:#111; padding:15px; margin-bottom:10px; border-radius:10px;">

                {{-- 👤 Decrypted Sender Name --}}
                <strong style="color:#6c8cff;">

                    {{ $comment->sender->name ?? 'Unknown User' }}

                </strong>

                {{-- 💬 Decrypted Message --}}
                <p style="color:#ccc; margin-top:10px;">

                    {{ $comment->content }}

                </p>

                {{-- ✍️ ECC Verification --}}
                @if($comment->verified)

                    <span style="color:limegreen; font-size:12px;">

                        ✔ Verified

                    </span>

                @else

                    <span style="color:red; font-size:12px;">

                        ❌ Tampered

                    </span>

                @endif

                {{-- 🕒 Time --}}
                <br>

                <small style="color:#777;">

                    {{ $comment->created_at->diffForHumans() }}

                </small>

            </div>

        @endforeach

    @endif

</div>

@endsection