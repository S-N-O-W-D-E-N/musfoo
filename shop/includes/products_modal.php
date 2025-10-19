<!-- Add New Product Modal -->
<div class="modal fade" id="addnew" tabindex="-1" role="dialog" aria-labelledby="addnewLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addnewLabel">Add New Product</h5>
            </div>
            <form action="product_add.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="product_name">Product Name</label>
                        <input type="text" class="form-control" id="product_name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="product_price">Product Price</label>
                        <input type="number" class="form-control" id="product_price" name="price"
                            min="1"
                            required
                            oninput="this.value = this.value.replace(/[^0-9]/g, ''); if (this.value < 1) this.value = 1;">
                        <small class="form-text text-muted">Please enter a positive integer (1 or above).</small>
                    </div>
                    

                    <div class="form-group">
                        <label for="product_category">Category</label>
                        <select class="form-control" id="product_category" name="category" required>
                            <?php 
                            $stmt_categ = $con->prepare("SELECT * FROM category");
                            $stmt_categ->execute();
                            while($row = $stmt_categ->fetch()){
                                ?>
                                <option value="<?=$row['id'];?>"><?=$row['name'];?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="product_status">Status</label>
                        <select class="form-control" id="product_status" name="status" required>
                            <option value="1">Available</option>
                            <option value="0">Unavailable</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="uploadProductPic" class="form-label">Upload Product Image</label>
                        <div class="input-group">
                            <input type="file" class="form-control" name="product_image" id="uploadProductPic" aria-describedby="fileHelp" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Add Product</button>
                </div>
            </form>
        </div>
    </div>
</div>