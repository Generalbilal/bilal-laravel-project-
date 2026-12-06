<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تعديل مهمة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">تعديل المهمة</h2>

    <div class="card">
        <div class="card-body">
            <form action="/tasks/{{ $task->id }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">العنوان</label>
                    <input type="text" name="title" class="form-control" value="{{ $task->title }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">الوصف</label>
                    <input type="text" name="description" class="form-control" value="{{ $task->description }}">
                </div>
                <button type="submit" class="btn btn-success">حفظ</button>
                <a href="/tasks" class="btn btn-secondary">رجوع</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
