<!DOCTYPE html>
<html>
<head>
    <title>All Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <div class="bg-primary text-white p-3 mb-3">
        <h4>All Posts</h4>
    </div>

    <a href="addpost" class="btn btn-primary">Add New</a>
    <button class="btn btn-danger" id="logoutbtn">Logout</button>
    <div id="postcontainer">

    </div>
</div>

<!-- VIEW MODAL -->
<div class="modal fade" id="viewModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5>View Post</h5></div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5>Update Post</h5></div>
      <form id="updateform">
      <div class="modal-body">
                    <input type="hidden" id="postid" class="form-control" value="">
                    <b>Title</b><input type="text" id="posttitle" class="form-control" value="">
                    <b>Description</b><input type="text" id="postdescription" class="form-control" value="">
                    <img id="showimage" width="150px">
                    <p>Upload image</p><input type="file" id="postimage" class="form-control" value="">
                
      </div>
      <div class="model-footer">
        <input type="submit" value="save changes" class="btn btn-secondary">
      </div>
      </form>
    </div>
  </div>
</div>

{{-- <script>
function logout() {
    localStorage.removeItem('token');
    window.location.href = "/";
}
</script> --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelector('#logoutbtn').addEventListener('click', function () {

    const token = localStorage.getItem('api_token');

    fetch('/api/logout', {
        method: 'POST',
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        //console.log(data);
        localStorage.removeItem('token');
        window.location.href = '/';
    })
    .catch(error => {
        console.error('Logout error:', error);
    });
});

function loadData(){
    const token = localStorage.getItem('api_token');
     
        fetch('/api/posts', {
        method: 'GET',
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
       // console.log(data);
        var allpost=data.data.post;

        const postcontainer=document.querySelector('#postcontainer');

        
        var tabledata=`<table class="table mt-3">
        <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Description</th>
                <th>View</th>
                <th>Update</th>
                <th>Delete</th>
            </tr>
        </thead>`;
        allpost.forEach(post => {
               tabledata+= `<tbody id="postTable">
            <!-- Dummy Data -->
            <tr>
               <td><img src="/uploads/${post.image}" alt="Post Image" width="100px"></td>
                <td>${post.title}</td>
                <td>${post.description}</td>
                <td><button class="btn btn-info btn-sm" data-bs-postid="${post.id}" data-bs-toggle="modal" data-bs-target="#viewModal">View</button></td>
                <td><button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-postid="${post.id}" data-bs-target="#editModal">Update</button></td>
                <td><button class="btn btn-danger btn-sm" onclick="deletePost(${post.id})">Delete</button></td>
            </tr>
        </tbody>`;
        });
   tabledata+=`</table>`;
   postcontainer.innerHTML=tabledata;
    })
    .catch(error => {
        console.error('Load posts error:', error);
    });
}
loadData();

//open sinlge post model
var singlepost=document.querySelector('#viewModal');
if(singlepost){
    singlepost.addEventListener('show.bs.modal',event=>{
         const btn=event.relatedTarget;
        const modalBody = document.querySelector('#viewModal .modal-body');
        modalBody.innerHTML='';
         const btnid=btn.getAttribute('data-bs-postid');

         const token = localStorage.getItem('api_token');

         fetch(`/api/posts/${btnid}`, {
        method: 'GET',
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data=>{
                    console.log(data);
                    const post = data.data;
                    modalBody.innerHTML = `
                        Title: ${post.title} <br>
                        Description: ${post.description} <br>
                        <img src="/uploads/${post.image}" width="150px"/>
                    `;
    })

    })
}

//code to fetch all data in form for updation
var updateModal=document.querySelector('#editModal');
if(updateModal){
    updateModal.addEventListener('show.bs.modal',event=>{
         const btn=event.relatedTarget;
     
         const btnid=btn.getAttribute('data-bs-postid');

         const token = localStorage.getItem('api_token');

         fetch(`/api/posts/${btnid}`, {
        method: 'GET',
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data=>{
                    
                    const post = data.data;
                    document.querySelector('#postid').value=post.id;
                    document.querySelector('#posttitle').value=post.title;
                    document.querySelector('#postdescription').value=post.description;
                    document.querySelector('#showimage').src=`/uploads/${post.image}`;
    })

    })
}


//code to update data
     var updateform=document.querySelector('#updateform');
    updateform.onsubmit=async (e)=>{
            e.preventDefault();

             const token = localStorage.getItem('api_token');
            
             const postid=document.querySelector('#postid').value;
             const title=document.querySelector('#posttitle').value;
             const description = document.querySelector('#postdescription').value;
             
             var formdata=new FormData();
              formdata.append('id',postid);
             formdata.append('title',title);
             formdata.append('description',description);
            if(!document.querySelector('#postimage').files[0]==''){
                 const image = document.querySelector('#postimage').files[0];
                  formdata.append('image',image);
             }

             var response=await fetch(`/api/posts/${postid}`, {
                    method: 'POST',
                    body:formdata,
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'X-HTTP-Method-Override':'PUT'
                    }
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log(data);
                        //localStorage.removeItem('token');
                        window.location.href = '/allposts';
                    })
                    .catch(error => {
                        console.error('Logout error:', error);
                    });
    }


//Delete POst
async function deletePost(postid){
      const token = localStorage.getItem('api_token');

         var response=await fetch(`/api/posts/${postid}`, {
                    method: 'Delete',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                    }
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log(data);
                        //localStorage.removeItem('token');
                        window.location.href = '/allposts';
                    })
                    .catch(error => {
                        console.error('Logout error:', error);
                    });
}
</script>

</body>
</html>
