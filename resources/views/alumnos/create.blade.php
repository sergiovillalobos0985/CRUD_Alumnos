@error('codigo')
    <div style="color: red;">{{ $message }}</div>
@enderror
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <input type="text" name="codigo" value="{{ old('codigo', $alumno->codigo ?? '') }}">
</body>
</html>