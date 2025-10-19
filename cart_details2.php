<?php

include 'includes/session.php';

// Initialize the output variable
$output = '';

// Check if the user is logged in
if (isset($_SESSION['user'])) {
    // Logged in user logic
    try {
        // Fetch cart items for the logged-in user
        $total = 0;

        // Check if there are items in the session cart
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $item) {
                $productid = $item['productid'];
                $quantity = $item['quantity'];

                // Insert the item into the database cart
                $stmt_insert = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity,type) VALUES (?, ?, ?, ?)
                                                ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)");
                $stmt_insert->bind_param("iiii", $user['id'], $productid, $quantity, 1);
                $stmt_insert->execute();
            }
            // Clear the session cart after transferring
            unset($_SESSION['cart']);
        }

        // Fetch updated cart items from the database
        $stmt = $conn->prepare("SELECT *, cart.id AS cartid FROM cart LEFT JOIN products ON products.id = cart.product_id WHERE cart.user_id = ? AND cart.type = 1");
        $stmt->bind_param("i", $user['id']);
        $stmt->execute();
        $result = $stmt->get_result();

        $output .= "
        <style>
            .modal{
                background: linear-gradient(135deg, #ff8008, #ffc837, #ffe29a);
                margin-top: 10px;
            }
        </style>
        <div class='row'>
            <div class='col-md-12'>
                <div class='alert alert-warning' id='alert1' style='display: none'>
                    Item removed successfully!
                </div>
            </div>
        </div>";
        while ($row = $result->fetch_assoc()) {
            $quantity = $row['quantity']; // No longer limited by stock

            $image = (!empty($row['photo'])) ? 'images/' . $row['photo'] : 'images/noimage.jpg';

            // Use the product price directly
            $price = $row['price'];
            $subtotal = $price * $quantity;
            $total += $subtotal;
            $shipping_fee = 50;
            
            $output .="
            
    			<div class='row cont' style='display: flex; background: #f2f2f2; flex-direction: row; align-items: center; justify-content: space-between; padding: 10px'>
    			    
    			    <div class='col-md-12' style='display: flex; flex-direction: row; justify-content: space-between; align-items: center;'>
    			        <div style='padding: 10px'>
    			        
            			    <div>
            			        <a href='product.php?product=".$row['product_id']."'><img src='".$image."' class='img-rounded img-thumbnail' style='width: 100%; height: 120px'></a>
            			    </div>
        			    
    			        </div>
    			        <div>
    			            <h5>
    				            <a href='product.php?product=".$row['product_id']."' style='color: goldenrod !important'>".$row['name']."</a><br>
    				            <p style='font-size: 12px; text-align: right' data-toggle='modal' data-target='#see_desc".$row['cartid']."'>See descriptions<span class='caret caret-down'></span></p>
    			            </h5>
    			            <h4 style='color: green'><b>&#8369; ".number_format($price, 2)."</b><br></h4>
    			            
    			            
    			            <div style='display: flex; justify-content: center; align-items: center;'>
    			                <span class='input-group-btn'>
                					<button type='button' id='minus' class='btn btn-sm btn-default btn-flat minus' data-id='".$row['cartid']."'><i class='fa fa-minus'></i></button>
                				</span>
                				<div>
                				<input type='text' class='form-control input-field' data-index='".$row['cartid']."' data-qty='".$quantity."' style='padding-left: 45px; width: 80px; height: 30px; text-align: center' value='".$quantity."' id='qty_".$row['cartid']."'>
                				</div>
    				            <span class='input-group-btn'>
    				                <button type='button' id='add' class='btn btn-sm btn-default btn-flat add' data-id='".$row['cartid']."'><i class='fa fa-plus'></i>
    				                </button>
    				            </span>
    			            </div>
    			        </div>
    			     </div>
    			 </div><hr>";
    			 $output .= '
			        <div class="modal fade" id="see_desc'.$row['cartid'].'" tabindex="1" role="dialog" aria-labelledby="myModalLabel">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel" style="color: deeppink">View Description</h4>
                                </div>
                                <div class="modal-body">
                                    <center><img src="'.$image.'" class="img-thumbnail" style="width: 100%; height: auto"></center>
                                    <br>
                                    <p>'.$row['description'].'</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
			    ';           

  
        }
        
        
        $stmt_check = $conn->prepare("SELECT *, cart.id AS cartid FROM cart LEFT JOIN products ON products.id = cart.product_id WHERE cart.user_id = ? AND cart.type = 1");
        $stmt_check->bind_param("i", $user['id']);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $output .= "
            <div class='row'>
                <div class='col-md-12'>
                    <div class='alert' style='display: flex; flex-direction: column; margin-top: 10px; background: #f2f2f2'>
                        <div style='display: flex; flex-direction: row; justify-content: space-between; align-items: center'>
                            <h4>Order summary</h4>
                            <p></p>
                        </div>
                        <div class='divider' style='border: 1px solid #222'></div>
                        <div style='display: flex; flex-direction: row; justify-content: space-between; align-items: center'>
                            <div>Subtotal</div>
                            <div><b>&#8369; " . number_format($total, 2) . "</b></div>
                        </div>
                        <div style='display: flex; flex-direction: row; justify-content: space-between; align-items: center'>
                            <div>Shipping</div>
                            <div><b>&#8369; " . number_format(50, 2) . "</b></div>
                        </div>
                        <div style='display: flex; flex-direction: row; justify-content: space-between; align-items: center'>
                            <div>Total</div>
                            <div><b>&#8369; " . number_format($total+50, 2) . "</b></div>
                        </div>
                        
                    </div>
                </div>
            </div>";
        }else{
            $output .= "
            <div class='row'>
                <div class='col-md-12'>
                    <div class='alert' style='text-align: center; margin-top: 10px; background: #f2f2f2'>Please checkout product first!</div>
                </div>
            </div>";
        }
        
        
        
    } catch (Exception $e) {
        $output .= "
        <div class='row'>
            <div class='col-md-12'>
                <div class='alert' style='text-align: center; margin-top: 10px; background: #f2f2f2'>" . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</div>
            </div>
        </div>
            
        ";
    }
} else {

       $output .= "
        <div class='row'>
            <div class='col-md-12'>
                <div class='alert' style='text-align: center; margin-top: 10px; background: #f2f2f2'>Kindly login first!</div>
            </div>
        </div>
            
        ";
}
   $output .="
    <script>
    	$(document).ready(function(){

    	$('.removefromcart').click(function() {
          var dataId = $(this).data('id');
            $.ajax({
    			type: 'POST',
    			url: 'cart_delete.php',
    			data: {
    				id: dataId
    			},
    			success: function(response){
        			window.scrollTo({
                      top: 0,
                      behavior: 'smooth'
                    });
    			  $('#alert1').fadeIn();
    
                  setTimeout(function() {
                    $('#alert1').fadeOut();
                    $('#alert1').hide();
                    location.reload();
                  }, 1500);
    			}
    		});
        });
		$('#edit_btn').on('click', function(){
		    $('#checkout_div').hide();
		    $('#edit_div').show();
		    $('#done_btn_div').show();
		    $('#edit_btn_div').hide();
		    
            $('#select_all').prop('checked', $('.selected_item:checked').length === $('.selected_item').length);
            $('#all').prop('checked', $('.selected_item:checked').length === $('.selected_item').length);
		});
		$('#done_btn').on('click', function(){
		    $('#checkout_div').show();
		    $('#edit_div').hide();
		    $('#done_btn_div').hide();
		    $('#edit_btn_div').show();
		    
            $('#select_all').prop('checked', $('.selected_item:checked').length === $('.selected_item').length);
            $('#all').prop('checked', $('.selected_item:checked').length === $('.selected_item').length);
		});
        $('.cont').on('keyup', '.input-field', function () {
            let value = $(this).val();
            let index = $(this).data('index');
            let qty = $(this).data('qty');
            if(value){
                $.ajax({
        			type: 'POST',
        			url: 'cart_update.php',
        			data: {
        				id: index,
        				qty: value
        			},
        			dataType: 'json',
        			success: function(response){
        			    if(response=='1'){
        			        let info = 'Sorry, you can only buy max ' +qty+ ' in one checkout.'
        			        window.alert(info);
        			    }
        			    window.location.reload();
        			}
        		});
            }
        });
	});

    </script>
    <script>
        $(document).ready(function () {
        
            $('#select_all').click(function () {
                $('.selected_item').prop('checked', this.checked);
                if(this.checked){
                    $('#btn_remove').removeAttr('disabled'); // Enable button
                }else{
                    $('#btn_remove').attr('disabled', 'disabled'); // Disable button
                }
            });
            $('#all').click(function () {
                $('.selected_item').prop('checked', this.checked);
                
                var selected = $('.selected_item:checked');
                var selectedBoxes = [];
                
                selected.each(function() {
                    selectedBoxes.push($(this).val());
                });
                $.ajax({
        			type: 'POST',
        			url: 'ajax.php',
        			data: {
        				id: selectedBoxes.join(',')
        			},
        			dataType: 'json',
        			success: function(response){
        				$('#gtotal').html(response);
        				$('#gtotal2').html(response);
        				const amount = parseFloat(response);
                        if (isNaN(amount)) {
                            $('#gtotal').html('Invalid number');
                            $('#gtotal2').html('Invalid number');
                        } else {
                            const pesoFormatter = new Intl.NumberFormat('en-PH', {
                                style: 'currency',
                                currency: 'PHP'
                            });
                            $('#gtotal').html(pesoFormatter.format(amount));
                            $('#gtotal2').html(pesoFormatter.format(amount));
                        }
        			}
        		});
            	$.ajax({
        			type: 'POST',
        			url: 'ajax2.php',
        			data: {
        				id: selectedBoxes.join(',')
        			},
        			dataType: 'json',
        			success: function(response){
        				$('#gtotal3').html(response);
        				const amount = parseFloat(response);
                        if (isNaN(amount)) {
                            $('#gtotal3').html('Invalid number');
                        } else {
                            const pesoFormatter = new Intl.NumberFormat('en-PH', {
                                style: 'currency',
                                currency: 'PHP'
                            });
                            $('#gtotal3').html(pesoFormatter.format(amount));
                        }
        			}
        		});
            	$.ajax({
        			type: 'POST',
        			url: 'ajax3.php',
        			data: {
        				id: selectedBoxes.join(',')
        			},
        			dataType: 'json',
        			success: function(response){
        				$('#gtotal4').html(response);
        				const amount = parseFloat(response);
                        if (isNaN(amount)) {
                            $('#gtotal4').html('Invalid number');
                        } else {
                            const pesoFormatter = new Intl.NumberFormat('en-PH', {
                                style: 'currency',
                                currency: 'PHP'
                            });
                            $('#gtotal4').html(pesoFormatter.format(amount));
                        }
        			}
        		});
                if(this.checked){
                    $('#btn_co').removeAttr('disabled'); // Enable button
                }else{
                    $('#btn_co').attr('disabled', 'disabled'); // Disable button
                }
            });


            $('.selected_item').click(function () {
                var selected = $('.selected_item:checked');
                
                if(selected.length > 0) {
                    var selectedBoxes = [];
                    
                    selected.each(function() {
                        selectedBoxes.push($(this).val());
                    });
                    $('#btn_co').removeAttr('disabled'); // Enable button
                    $('#btn_remove').removeAttr('disabled'); // Enable button
                    $.ajax({
            			type: 'POST',
            			url: 'ajax.php',
            			data: {
            				id: selectedBoxes.join(',')
            			},
            			dataType: 'json',
            			success: function(response){
            				$('#gtotal').html(response);
            				$('#gtotal2').html(response);
            				const amount = parseFloat(response);
                            if (isNaN(amount)) {
                                $('#gtotal').html('Invalid number');
                                $('#gtotal2').html('Invalid number');
                            } else {
                                const pesoFormatter = new Intl.NumberFormat('en-PH', {
                                    style: 'currency',
                                    currency: 'PHP'
                                });
                                $('#gtotal').html(pesoFormatter.format(amount));
                                $('#gtotal2').html(pesoFormatter.format(amount));
                            }
            			}
            		});
            		$.ajax({
            			type: 'POST',
            			url: 'ajax2.php',
            			data: {
            				id: selectedBoxes.join(',')
            			},
            			dataType: 'json',
            			success: function(response){
            				$('#gtotal3').html(response);
            				const amount = parseFloat(response);
                            if (isNaN(amount)) {
                                $('#gtotal3').html('Invalid number');
                            } else {
                                const pesoFormatter = new Intl.NumberFormat('en-PH', {
                                    style: 'currency',
                                    currency: 'PHP'
                                });
                                $('#gtotal3').html(pesoFormatter.format(amount));
                            }
            			}
            		});
            		$.ajax({
            			type: 'POST',
            			url: 'ajax3.php',
            			data: {
            				id: selectedBoxes.join(',')
            			},
            			dataType: 'json',
            			success: function(response){
            				$('#gtotal4').html(response);
            				const amount = parseFloat(response);
                            if (isNaN(amount)) {
                                $('#gtotal4').html('Invalid number');
                            } else {
                                const pesoFormatter = new Intl.NumberFormat('en-PH', {
                                    style: 'currency',
                                    currency: 'PHP'
                                });
                                $('#gtotal4').html(pesoFormatter.format(amount));
                            }
            			}
            		});
                }else{
                    $('#btn_co').attr('disabled', 'disabled'); // Disable button
                    $('#btn_remove').attr('disabled', 'disabled'); // Disable button
                }
                $('#select_all').prop('checked', $('.selected_item:checked').length === $('.selected_item').length);
                $('#all').prop('checked', $('.selected_item:checked').length === $('.selected_item').length);
            });
            
            
            $('#btn_remove').click(function() {
            
                var selected = $('.selected_item:checked');

                if(selected.length > 0) {
                    var selectedValues = [];
                    
                    selected.each(function() {
                        selectedValues.push($(this).val());
                    });
                    $.ajax({
            			type: 'POST',
            			url: 'cart_delete.php',
            			data: {
            				id: selectedValues.join(',')
            			},
            			dataType: 'json',
            			success: function(response){
            				window.alert(response);
            			}
            		});
                    
                } else {
                    window.alert('No checkboxes selected.');
                }
                
            });
        });
    </script>
    ";
echo $output;
exit;
