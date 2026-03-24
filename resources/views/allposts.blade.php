<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Posts</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    
    <!-- jQuery + Bootstrap JS -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <style>
        body {
            background: #f5f5f5;
        }
        .container {
            margin-top: 40px;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        #logoutBtn {
            float: right;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Header -->
    <div class="header">
        <div>
            <h3>All Posts</h3>
            <p class="text-muted">Manage your posts easily</p>
        </div>

        <div>
            <button class="btn btn-primary" data-toggle="modal" data-target="#myModal">
                + Add Post
            </button>
            <button class="btn btn-danger" id="logoutBtn">Logout</button>
        </div>
    </div>

    <hr>

    <!-- Table -->

    <div class="row">
        <div class="col-md-12">
            <div id="postContainer">


            </div>
            
        </div>
    </div>

    

</div>

<!-- Modal -->
<div class="modal fade" id="myModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add New Post</h4>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <form id="postForm">

                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" id="title" class="form-control" placeholder="Enter title" required>
                    </div>

                    <div class="form-group">
                        <label>Content</label>
                        <input type="text" id="content" class="form-control" placeholder="Enter content" required>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea id="description" class="form-control" rows="3" placeholder="Enter description" required></textarea>
                    </div>

                    <div class="form-group">
                        <label>Upload Image</label>
                        <input type="file" id="image" class="form-control">
                        <img id="imagePreview" style="width:80px; margin-top:10px; display:none;">
                    </div>

                    <button type="submit" class="btn btn-success btn-block">
                        Save Post
                    </button>

                </form>
            </div>

        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Edit Post</h4>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <form id="editForm">
                    <input type="hidden" id="editId">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" id="editTitle" class="form-control" placeholder="Enter title" required>
                    </div>

                    <div class="form-group">
                        <label>Content</label>
                        <input type="text" id="editContent" class="form-control" placeholder="Enter content" required>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea id="editDescription" class="form-control" rows="3" placeholder="Enter description" required></textarea>
                    </div>

                    <div class="form-group">
                        <label>Upload Image</label>
                        <input type="file" id="editImage" class="form-control">
                        <img id="editImagePreview" style="width:80px; margin-top:10px; display:none;">
                    </div>

                    <button type="submit" class="btn btn-success btn-block">
                        Update Post
                    </button>

                </form>
            </div>

        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">View Post</h4>
            </div>
            <div class="modal-body">
                <h4 id="viewTitle"></h4>
                <p><strong>Content:</strong> <span id="viewContent"></span></p>
                <p><strong>Description:</strong> <span id="viewDescription"></span></p>
                <img id="viewImage" style="width:100%; max-width:300px; display:block; margin-top:10px;" />
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Your JavaScript code here

    document.querySelector("#logoutBtn").addEventListener("click", function() {
    const token =    localStorage.getItem("token");

  

        fetch('/api/logout', {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
            }
        })
        .then(response => response.json())
        .then(data => {
            localStorage.removeItem("token");
            window.location.href = "http://localhost:8000";
        });
    });

    function fetchPosts() {
        const token = localStorage.getItem("token");
        // console.log("Token:", token);
        //   console.log(localStorage.getItem("api_token"));

        fetch('/api/posts', {
            method: "GET",
            headers: {
                'Authorization': `Bearer ${token}`,
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            // Handle the fetched posts data
            // console.log(data);
          let    allposts = data.data;
            const postContainer = document.getElementById("postContainer");
       let html =`
            <div class="table-responsive">
            <table class="table table-bordered table-striped table-condensed">
                <thead>
                    <tr class="info">
                        <th>Title</th>
                        <th>Content</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th width="120">Actions</th>
                    </tr>
                </thead>
                `;
                if(allposts.length > 0) {
                    allposts.forEach(post => {
                        html += `
                            <tr>
                                <td>${post.title}</td>
                                <td>${post.content}</td>
                                <td>${post.description}</td>
                                <td><img src="/uploads/${post.image}" style="width:80px;"></td>
                                <td>
                                    <button class="btn btn-sm btn-info view-btn" data-id="${post.id}" title="View"><span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span></button>
                                    <button class="btn btn-sm btn-primary edit-btn" data-id="${post.id}" title="Edit"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></button>
                                    <button class="btn btn-sm btn-danger delete-btn" data-id="${post.id}" title="Delete"><span class="glyphicon glyphicon-trash" aria-hidden="true"></span></button>
                                </td>
                            </tr>
                        `;
                    });
                } else {
                    html += `
                    <tr>
                        <td colspan="5" class="text-center text-muted">No Posts Found</td>
                    </tr>
                    `;
                }
          html +=  `</table></div>`;
          postContainer.innerHTML = html;

          // Add event listeners for edit and delete buttons
          addButtonListeners();
        })
        .catch(error => {
            console.error('Error fetching posts:', error);
            const postContainer = document.getElementById("postContainer");
            postContainer.innerHTML = '<p>Error loading posts. Please check your authentication.</p>';
        });
    }

    function addButtonListeners() {
        const postContainer = document.getElementById("postContainer");

        // Edit button
        postContainer.addEventListener('click', function(e) {
            if (e.target.classList.contains('edit-btn')) {
                const id = e.target.getAttribute('data-id');
                editPost(id);
            }
        });

        // View button
        postContainer.addEventListener('click', function(e) {
            if (e.target.classList.contains('view-btn')) {
                const id = e.target.getAttribute('data-id');
                viewPost(id);
            }
        });

        // Delete button
        postContainer.addEventListener('click', function(e) {
            if (e.target.classList.contains('delete-btn')) {
                const id = e.target.getAttribute('data-id');
                deletePost(id);
            }
        });
    }

    function editPost(id) {
        // Fetch post data
        const token = localStorage.getItem("token");
        fetch(`/api/posts/${id}`, {
            method: "GET",
            headers: {
                'Authorization': `Bearer ${token}`,
            }
        })
        .then(response => response.json())
        .then(data => {
            const post = data.data.post[0]; // Assuming it's an array
            document.getElementById('editId').value = post.id;
            document.getElementById('editTitle').value = post.title;
            document.getElementById('editContent').value = post.content;
            document.getElementById('editDescription').value = post.description;
            if (post.image) {
                document.getElementById('editImagePreview').src = '/uploads/' + post.image;
                document.getElementById('editImagePreview').style.display = 'block';
            }
            $('#editModal').modal('show');
        })
        .catch(error => {
            console.error('Error fetching post:', error);
        });
    }

    function viewPost(id) {
        const token = localStorage.getItem("token");
        fetch(`/api/posts/${id}`, {
            method: "GET",
            headers: {
                'Authorization': `Bearer ${token}`,
            }
        })
        .then(response => response.json())
        .then(data => {
            const post = data.data.post[0];
            document.getElementById('viewTitle').innerText = post.title;
            document.getElementById('viewContent').innerText = post.content;
            document.getElementById('viewDescription').innerText = post.description;
            document.getElementById('viewImage').src = post.image ? '/uploads/' + post.image : '';
            $('#viewModal').modal('show');
        })
        .catch(error => {
            console.error('Error fetching post:', error);
        });
    }

    function deletePost(id) {
        if (confirm('Are you sure you want to delete this post?')) {
            const token = localStorage.getItem("token");
            fetch(`/api/posts/${id}`, {
                method: "DELETE",
                headers: {
                    'Authorization': `Bearer ${token}`,
                }
            })
            .then(response => response.json())
            .then(data => {
                alert('Post deleted successfully');
                fetchPosts(); // Refresh the list
            })
            .catch(error => {
                console.error('Error deleting post:', error);
            });
        }
    }
    fetchPosts();



    // Handle add post form
    document.getElementById('postForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const token = localStorage.getItem("token");
        const formData = new FormData();
        formData.append('title', document.getElementById('title').value);
        formData.append('content', document.getElementById('content').value);
        formData.append('description', document.getElementById('description').value);
        formData.append('image', document.getElementById('image').files[0]);

        fetch('/api/posts', {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            alert('Post added successfully');
            $('#myModal').modal('hide');
            document.getElementById('postForm').reset();
            fetchPosts(); // Refresh the list
        })
        .catch(error => {
            console.error('Error adding post:', error);
        });
    });

    // Handle edit post form
    document.getElementById('editForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const token = localStorage.getItem("token");
        const id = document.getElementById('editId').value;
        const formData = new FormData();
        formData.append('title', document.getElementById('editTitle').value);
        formData.append('content', document.getElementById('editContent').value);
        formData.append('description', document.getElementById('editDescription').value);
        const imageFile = document.getElementById('editImage').files[0];
        if (imageFile) {
            formData.append('image', imageFile);
        }
        formData.append('_method', 'PUT'); // For Laravel PUT

        fetch(`/api/posts/${id}`, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            alert('Post updated successfully');
            $('#editModal').modal('hide');
            document.getElementById('editForm').reset();
            document.getElementById('editImagePreview').style.display = 'none';
            fetchPosts(); // Refresh the list
        })
        .catch(error => {
            console.error('Error updating post:', error);
        });
    });


// Delete post


</script>
</body>

</html>