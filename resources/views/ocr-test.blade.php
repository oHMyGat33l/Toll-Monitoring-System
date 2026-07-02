<form action="/ocr-test" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="file" name="foto">
    <button type="submit">Scan OCR</button>
</form>