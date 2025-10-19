<?php
include 'includes/session.php';
include 'includes/header.php'; 
?>


<body class="hold-transition sidebar-mini layout-fixed">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.9.1/summernote.min.css" integrity="sha512-342i6c96DulZwyEUbzx5CToh/lcow8B+AJKxQBix9y7C7fueaL3kMuQAolpHKJ+yUD2uxqyZMsChru+bvZuWUg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <div class="wrapper">

        <?php include 'includes/navbar.php'; ?>
        <?php include 'includes/sidebar.php'; ?>

        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">All Products</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">All Products</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <a href="#addnew" data-toggle="modal" class="btn btn-sm btn-flat" style="background: linear-gradient(135deg, #4caf50, #ffeb3b); border: 1px solid black; box-shadow: 2px 2px 2px #222; border-radius: 2px; color: white; font-weight: bolder" id="addproduct"><i class="fa fa-plus" style="color: white !important"></i> New</a>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="example1" class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Product Name</th>
                                                    <th>Photo</th>
                                                    <th>Description</th>
                                                    <th>Price</th>
                                                    <th>Stocks</th>
                                                    <th>Category</th>
                                                    <th>Action</th>
                                                    <th>Tools</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "SELECT p.*, c.name AS categ_name
                                                        FROM products p
                                                        INNER JOIN category c ON p.categ_id=c.id
                                                        WHERE p.shop_id = $userId AND p.delete_flag = 0";

                                                $result = mysqli_query($conn, $sql);

                                                if (mysqli_num_rows($result) > 0) {
                                                    while ($row = mysqli_fetch_assoc($result)) {
                                                        // Display product data
                                                        echo "<tr>";
                                                        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                                                        echo "<td><img src='" . (!empty($row['photo']) ? '../images/' . $row['photo'] : '../images/noimage.jpg') . "' height='70px' width='70px'></td>";
                                                        echo "<td>" . $row['description'] . "</td>";
                                                        echo "<td>&#8369;" . number_format($row['price'], 2) . "</td>";
                                                        echo "<td>" . $row['new_stock']. "</td>";
                                                        echo "<td>" . $row['categ_name']. "</td>";
                                                        if($row['inventory']==0){
                                                            echo "<td style='display: flex; width: 150px; font-size: 12px'>
                                                            <a href='#' class='move' data-id='" . $row['id'] . "'>
                                                            <i class='fa fa-arrow-right'></i> Move To Inventory
                                                            </a></td>";
                                                        }else{
                                                            echo "<td class='alert alert-success bg-light' style='color: green !important'><i class='fa fa-check-circle'></i> Added</td>";
                                                        }
                                                        
                                                        
                                                        echo "<td style='display: flex; width: 150px'>
                                                            <button class='btn btn-primary btn-sm add btn-flat' data-id='" . $row['id'] . "'><i class='fa fa-plus'></i> Add</button>
                                                            <button class='btn btn-success btn-sm btn-flat' data-toggle='modal' data-target='#edit".$row['id']."'><i class='fa fa-edit'></i> Edit</button>
                                                            <button class='btn btn-danger btn-sm delete btn-flat' data-id='" . $row['id'] . "'><i class='fa fa-trash'></i> Delete</button>
                                                        </td>";
                                                        echo "</tr>";
                                                        
                                                        ?>
                                                        
                                                        <div class="modal fade" id="edit<?=$row['id'];?>" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                          <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                              <div class="modal-header">
                                                                <h4 class="modal-title"><b>Edit Product</b></h4>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                  <span aria-hidden="true">&times;</span></button>
                                                              </div>
                                                              <div class="modal-body">
                                                                <form class="form-horizontal" method="POST" action="products_edit.php">
                                                                  <input type="hidden" class="prodid" name="id" value="<?=$row['id'];?>">
                                                                  <div class="form-group">
                                                                    <label for="edit_name" class="col-sm-12 control-label">Name</label>
                                                        
                                                                    <div class="col-sm-12">
                                                                      <input type="text" class="form-control" id="edit_name" name="name" value="<?=htmlspecialchars($row['name']);?>">
                                                                    </div>
                                                                  </div>
                                                                  <div class="form-group">
                                                                    <label for="edit_price" class="col-sm-12 control-label">Price</label>
                                                        
                                                                    <div class="col-sm-12">
                                                                      <input type="text" class="form-control" id="edit_price" name="price" pattern="[0-9]*"
                                                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');" value="<?=$row['price'];?>">
                                                                    </div>
                                                                  </div>
                                                                  <p><b>Category</b></p>
                                                                  <div class="form-group">
                                                                    <div class="col-sm-12">
                                                                        <select class="form-control" name="category" id="category">
                                                                            <?php
                                                                            $stmt_get_categ = $con->prepare("SELECT * FROM category");
                                                                            $stmt_get_categ->execute();
                                                                            while($val=$stmt_get_categ->fetch()){
                                                                                ?>
                                                                                <option value="<?=$val['id'];?>" 
                                                                                    <?php if ($val['id']==$row['categ_id']){ echo "selected"; }; ?>><?=$val['name'];?></option>
                                                                                <?php
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                    </div>
                                                        
                                                                  </div>
                                                                  <p><b>Description</b></p>
                                                                  <div class="form-group">
                                                                    <div class="col-sm-12">
                                                                      <textarea id="editor2" class="form-control" name="description"><?=$row['description'];?></textarea>
                                                                    </div>
                                                        
                                                                  </div>
                                                              </div>
                                                              <div class="modal-footer">
                                                                <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal"><i
                                                                    class="fa fa-close"></i> Close</button>
                                                                <button type="submit" id="btn_upd<?=$row['id'];?>" class="btn btn-success btn-flat" name="edit"><i class="fa fa-check-square-o"></i>
                                                                  Update</button>
                                                                </form>
                                                              </div>
                                                            </div>
                                                          </div>
                                                        </div>
                                                        
                                                        <?php
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='6'>No products found.</td></tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <?php include 'includes/footer.php'; ?>
        <?php include 'includes/products_modal.php'; ?>
        <?php include 'includes/products_modal2.php'; ?>
    </div>
    <?php include 'includes/scripts.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.9.1/summernote.min.js" integrity="sha512-07bR+AJ2enmNU5RDrZkqMfVq06mQHgFxcmWN/hNSNY4E5SgYNOmTVqo/HCzrSxBhWU8mx3WB3ZJOixA9cRnCdA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        $(function() {
            // Handle click events for edit, delete, and add buttons
            $(document).on('click', '.delete, .move, .add', function(e) {
                e.preventDefault();
                var id = $(this).data('id');

                if ($(this).hasClass('delete')) {
                    $('#delete').modal('show');
                    getRow(id); // Fetch and populate data for editing
                } else if ($(this).hasClass('move')) {
                    $('#move').modal('show'); // Show add modal
                    getRow(id); // Fetch and populate data for editing
                } else if ($(this).hasClass('add')) {
                    $('#add').modal('show'); // Show add modal
                    getRow2(id); // Fetch and populate data for editing
                }
            });
            
            // Handle click event to add a new product
            $('#addproduct').click(function(e) {
                e.preventDefault();
                getCategory();
                getSubCategory();
            });

            // Clean up when modals are hidden
            $("#add, #delete, #move").on("hidden.bs.modal", function() {
                $('.append_items').remove();
            });

            // Function to get product details and populate edit modal
            function getRow(id) {
                $.ajax({
                    type: 'POST',
                    url: 'products_row.php',
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#desc').html(response.description);
                        $('.name').html(response.prodname);
                        $('.prodid').val(response.prodid);
                        $('.name2').html(response.prodname);
                        $('.prodid2').val(response.prodid);
                        $('#edit_name').val(response.prodname);
                        $('#product_name').val(response.prodname);
                        $('#edit_price').val(response.price);
                        $('#category').val(response.category);
                        $('textarea#editor2').summernote({
                            placeholder: response.description,
                            tabsize: 2,
                            height: 100,
                      toolbar: [
                            ['style', ['style']],
                            ['font', ['bold', 'italic', 'underline', 'clear']],
                            // ['font', ['bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear']],
                            //['fontname', ['fontname']],
                           // ['fontsize', ['fontsize']],
                            ['color', ['color']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['height', ['height']],
                            ['table', ['table']],
                            ['insert', ['link', 'picture', 'hr']],
                            //['view', ['fullscreen', 'codeview']],
                            ['help', ['help']]
                          ],
                        }).summernote('code', response.description);
                        
                    },
                    error: function() {
                        alert('Error fetching product details');
                    }
                });
            }
            // Function to get product details and populate edit modal
            // Function to get product details and populate edit modal
            function getRow2(id) {
                $.ajax({
                    type: 'POST',
                    url: 'products_row2.php',
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        
                        $('.prodid').val(response.prodid);
                        $('#product_name').val(response.prodname);
                        $('#new_price2').val(response.new_price);
                        $('#new_stock2').val(response.new_stock);
                        $('#expiry_date2').val(response.expiry_date);
                    },
                    error: function() {
                        alert('Error fetching product details');
                    }
                });
            }
            
            $('textarea#description, textarea#editor2').summernote({
                placeholder: '',
                tabsize: 2,
                height: 100,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    // ['font', ['bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear']],
                    //['fontname', ['fontname']],
                   // ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'hr']],
                    //['view', ['fullscreen', 'codeview']],
                    ['help', ['help']]
                  ],
            });
        });
    </script>
</body>

</html>
