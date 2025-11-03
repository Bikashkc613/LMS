function showSection(id){
  document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
  document.getElementById(id).classList.add('active');
  if(document.getElementById('bookFormContainer')) document.getElementById('bookFormContainer').style.display='none';
}

function toggleBookForm(){
  const f=document.getElementById('bookFormContainer');
  f.style.display=(f.style.display==='none')?'block':'none';
  document.getElementById('bookForm').reset();
  document.getElementById('bookId').value='';
}

function loadBooks(){
  fetch('books.php?action=view').then(r=>r.text()).then(html=>document.getElementById('bookList').innerHTML=html);
}

function searchBooks(){
  const q=document.getElementById('searchBox').value;
  fetch('books.php?action=search&query='+q).then(r=>r.text()).then(html=>document.getElementById('bookList').innerHTML=html);
}

document.getElementById('bookForm').addEventListener('submit',function(e){
  e.preventDefault();
  const formData=new FormData(this);
  fetch('books.php?action=save',{method:'POST',body:formData}).then(()=>{loadBooks();toggleBookForm();updateDashboard();});
});

function editBook(id){
  fetch('books.php?action=get&id='+id).then(r=>r.json()).then(data=>{
    document.getElementById('bookId').value=data.id;
    document.getElementById('bookTitle').value=data.title;
    document.getElementById('bookAuthor').value=data.author;
    document.getElementById('bookGenre').value=data.genre;
    document.getElementById('bookYear').value=data.year;
    document.getElementById('bookFormContainer').style.display='block';
  });
}

function deleteBook(id){
  if(confirm('Delete this book?')) fetch('books.php?action=delete&id='+id).then(()=>loadBooks()).then(()=>updateDashboard());
}

// Issue book
document.getElementById('issueForm').addEventListener('submit',function(e){
  e.preventDefault();
  const data=new FormData(this);
  fetch('issue_book.php',{method:'POST',body:data}).then(()=>{this.reset();loadBooks();updateDashboard();});
});

// Return book
document.getElementById('returnForm').addEventListener('submit',function(e){
  e.preventDefault();
  const data=new FormData(this);
  fetch('return_book.php',{method:'POST',body:data}).then(()=>{this.reset();loadBooks();updateDashboard();});
});

function loadReports(){
  fetch('report.php').then(r=>r.text()).then(html=>document.getElementById('reportList').innerHTML=html);
}

function updateDashboard(){
  fetch('books.php?action=view').then(r=>r.text()).then(html=>{
    const total=document.querySelectorAll('#bookList table tr').length-1;
    const issued=document.querySelectorAll('#bookList table tr td:nth-child(6)').length;
    document.getElementById('totalBooks').innerText=total;
    let issuedCount=0;
    document.querySelectorAll('#bookList table tr td:nth-child(6)').forEach(td=>{if(td.innerText=='issued') issuedCount++;});
    document.getElementById('booksIssued').innerText=issuedCount;
    document.getElementById('booksAvailable').innerText=total-issuedCount;
  });
}

// Initial load
loadBooks();
updateDashboard();
loadReports();
