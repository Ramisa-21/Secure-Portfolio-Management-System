@extends('layouts.app')

@section('content')

<div class="container d-flex justify-content-center align-items-center"
     style="min-height: 90vh;">

    <div class="card shadow-lg border-0"
         style="
            width: 100%;
            max-width: 600px;
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 35px;
            color: white;
         ">

        <h1 class="text-center mb-4"
            style="
                font-size: 48px;
                font-weight: 700;
                color: black;
            ">
            Edit Project
        </h1>

        {{-- ✅ Success --}}
        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        {{-- ❌ Error --}}
        @if(session('error'))

            <div class="alert alert-danger">
                {{ session('error') }}
            </div>

        @endif

        {{-- ❌ Validation Errors --}}
        @if($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form action="{{ route('admin.projects.update', $project->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            {{-- 📌 Project Title --}}
            <div class="mb-4">

                <label class="form-label fw-bold mb-2 d-block">
                    Project Title
                </label>

                <input type="text"
                       name="title"
                       value="{{ old('title', $project->title) }}"
                       class="form-control"
                       required
                       style="
                            height: 52px;
                            border-radius: 12px;
                            padding: 12px;
                       ">
            </div>

            {{-- 📝 Description --}}
            <div class="mb-4">

                <label class="form-label fw-bold mb-2 d-block">
                    Description
                </label>

                <textarea name="description"
                          class="form-control"
                          rows="5"
                          required
                          style="
                                border-radius: 12px;
                                resize: none;
                                padding: 14px;
                                width: 100%;
                                min-height: 140px;
                          ">{{ old('description', $project->description) }}</textarea>
            </div>

            {{-- 🛠 Technology Tags --}}
            <div class="mb-4">

                <label class="form-label fw-bold mb-2 d-block">
                    Technology Tags
                </label>

                <input type="text"
                       name="technology_tags"
                       value="{{ old('technology_tags', $project->technology_tags) }}"
                       class="form-control"
                       style="
                            height: 52px;
                            border-radius: 12px;
                            padding: 12px;
                       ">
            </div>

            {{-- 🔗 GitHub Link --}}
            <div class="mb-4">

                <label class="form-label fw-bold mb-2 d-block">
                    GitHub Link
                </label>

                <input type="url"
                       name="github_link"
                       value="{{ old('github_link', $project->github_link) }}"
                       class="form-control"
                       style="
                            height: 52px;
                            border-radius: 12px;
                            padding: 12px;
                       ">
            </div>

            {{-- 🌐 Live Demo --}}
            <div class="mb-4">

                <label class="form-label fw-bold mb-2 d-block">
                    Live Demo Link
                </label>

                <input type="url"
                       name="live_demo_link"
                       value="{{ old('live_demo_link', $project->live_demo_link) }}"
                       class="form-control"
                       style="
                            height: 52px;
                            border-radius: 12px;
                            padding: 12px;
                       ">
            </div>

            {{-- 🚀 Submit --}}
            <button type="submit"
                    class="btn btn-primary w-100"
                    style="
                        height: 55px;
                        border-radius: 12px;
                        font-size: 22px;
                        font-weight: 600;
                    ">

                Update Project

            </button>

        </form>

    </div>

</div>

@endsection