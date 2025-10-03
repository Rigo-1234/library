<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Library Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Dashboard</h2>
      <button id="logoutBtn" class="btn btn-danger">Logout</button>
    </div>
    <div id="userInfo" class="mb-3"></div>
    <h4>Books</h4>
    <div id="book-list"></div>
    <h4 class="mt-5">My Borrowed Books</h4>
    <div id="borrowed-list"></div>
  </div>
  <script>
    // Check login
    let user = JSON.parse(localStorage.getItem('user'));
    if (!user) window.location.href = 'login.html';
    document.getElementById('userInfo').innerHTML = `<strong>User:</strong> ${user.username} <span class="badge bg-secondary">${user.role}</span>`;

    // Logout
    document.getElementById('logoutBtn').onclick = function() {
      localStorage.removeItem('user');
      window.location.href = 'login.html';
    };

    // List books
    function loadBooks() {
      fetch('../backend/api/books.php')
        .then(res => res.json())
        .then(books => {
          let html = '<table class="table table-bordered"><tr><th>Title</th><th>Author</th><th>ISBN</th><th>Available</th><th>Action</th></tr>';
          books.forEach(book => {
            html += `<tr>
              <td>${book.title}</td>
              <td>${book.author}</td>
              <td>${book.isbn || ''}</td>
              <td>${book.available}</td>
              <td>
                ${book.available > 0 ? `<button class="btn btn-sm btn-success" onclick="borrowBook(${book.id})">Borrow</button>` : ''}
              </td>
            </tr>`;
          });
          html += '</table>';
          document.getElementById('book-list').innerHTML = html;
        });
    }
    loadBooks();

    // Borrow book
    function borrowBook(bookId) {
      fetch('../backend/api/transactions.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({user_id: user.id, book_id: bookId})
      })
      .then(res => res.json())
      .then(() => {
        loadBooks();
        loadBorrowed();
      });
    }

    // List borrowed books
    function loadBorrowed() {
      fetch('../backend/api/transactions.php')
        .then(res => res.json())
        .then(transactions => {
          let myBooks = transactions.filter(t => t.user_id == user.id && !t.returned);
          let html = '<table class="table table-bordered"><tr><th>Title</th><th>Borrow Date</th><th>Action</th></tr>';
          myBooks.forEach(t => {
            html += `<tr>
              <td>${t.title}</td>
              <td>${t.borrow_date}</td>
              <td><button class="btn btn-sm btn-warning" onclick="returnBook(${t.id}, ${t.book_id})">Return</button></td>
            </tr>`;
          });
          html += '</table>';
          document.getElementById('borrowed-list').innerHTML = html;
        });
    }
    loadBorrowed();

    // Return book
    function returnBook(transactionId, bookId) {
      fetch('../backend/api/transactions.php', {
        method: 'PUT',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({transaction_id: transactionId, book_id: bookId})
      })
      .then(res => res.json())
      .then(() => {
        loadBooks();
        loadBorrowed();
      });
    }
  </script>
</body>
</html>