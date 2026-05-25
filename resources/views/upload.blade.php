<div>
    <!-- Be present above all else. - Naval Ravikant -->

    <h1>File Upload</h1>
    <form action="upload" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file" required>
        <button type="submit">Upload</button>
    </form>
</div>