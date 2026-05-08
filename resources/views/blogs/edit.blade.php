<h2>Edit Blog</h2>

<form method="POST" action="{{ route('blog.update', $blog->id) }}">
    @csrf

    <input type="text" name="title" value="{{ $blog->title }}"><br><br>

    <textarea name="content">{{ $blog->content }}</textarea><br><br>

    <input type="text" name="external_link" value="{{ $blog->external_link }}"><br><br>

    <button type="submit">Update Blog</button>
</form>