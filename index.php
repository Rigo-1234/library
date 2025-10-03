<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Library Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <h1 class="mb-4">Library Management System</h1>
    <div id="book-list"></div>
  </div>
  <script>
    fetch('../backend/api/books.php')
      .then(res => res.json())
      .then(books => {
        let html = '<table class="table table-bordered"><tr><th>Title</th><th>Author</th><th>ISBN</th><th>Available</th></tr>';
        books.forEach(book => {
          html += `<tr>
            <td>${book.title}</td>
            <td>${book.author}</td>
            <td>${book.isbn || ''}</td>
            <td>${book.available}</td>
          </tr>`;
        });
        html += '</table>';
        document.getElementById('book-list').innerHTML = html;
      });
  </script>
</body>
</html>