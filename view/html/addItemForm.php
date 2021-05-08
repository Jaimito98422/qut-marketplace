<div class="loginFormDiv">
  <form  class="loginForm addItemForm" action="../../model/pdoAddProduct.php" method="post" enctype="multipart/form-data">
      <div class="loginToQUTServices">
          <h2 class="loginServiceHeader">CREATE NEW LISTING</h2>
      </div>
      <div class="form-group formLoginSpacing emailLabel">
        <label for="exampleInputEmail1">Product Name</label>
        <input type="text" class="form-control" name="productName" id="productName" maxlength="20" required aria-describedby="emailHelp" placeholder="Product Name">
      </div>
      <div class="form-group formLoginSpacing">
        <label for="exampleInputPassword1">Quantity (Max 10)</label>
        <input type="number" class="form-control" name="productQuantity" id="productQuantity" maxlength="10" required placeholder="Product Quantity">
      </div>
      <div class="form-group formLoginSpacing">
        <label for="exampleInputPassword1">Price Per Item A$ AUD</label>
        <input type="number" class="form-control" name="productPrice" id="productPrice" maxlength="10" required placeholder="Product Quantity">
      </div>
      <div class="form-group formLoginSpacing">
      <label>Item Category</label>
      <select name="category" class="form-control">
          <option>Electronics</option>
          <option>Arts</option>
          <option>Industrial</option>
      </select>
      </div>
      <div class="form-group formLoginSpacing">
        <textarea placeholder="Max 200 Characters" maxlength="200" name="itemDesc" class="form-control" aria-label="With textarea"></textarea>
      </div>
      <div class="form-group formLoginSpacing">
      <input type="file" name="imageUpload" id="imageUpload" accept="image/*"/>
      </div>
      <button type="submit" class="btn btn-primary loginButton">Add Listing</button>
    </form>
</div>