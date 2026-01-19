<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <div class="bg-primary text-white p-3 mb-3">
        <h4>Create Post</h4>
    </div>
    <form id="formdata">
    <input class="form-control mb-3" id='title' placeholder="Title">
    <textarea class="form-control mb-3" id="description" placeholder="Description"></textarea>
    <input type="file" class="form-control mb-3" id="image">

    <button class="btn btn-primary">Submit</button>
    <a href="allposts" class="btn btn-secondary">Back</a>
    </form>
</div>


<script>
    var addform=document.querySelector('#formdata');
    addform.onsubmit=async (e)=>{
            e.preventDefault();

             const token = localStorage.getItem('api_token');

             const title=document.querySelector('#title').value;
             const description = document.querySelector('#description').value;
            const image = document.querySelector('#image').files[0];

             var formdata=new FormData();
             formdata.append('title',title);
             formdata.append('description',description);
             formdata.append('image',image);

             var response=await fetch('/api/posts', {
                    method: 'POST',
                    body:formdata,
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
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
