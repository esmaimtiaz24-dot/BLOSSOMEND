<?php
require_once __DIR__ . '/../includes/functions.php'; require_admin();
$id=(int)($_GET['id']??0); $editing=$id>0;
$categories=['Bags & Pouches','Hair & Jewellery','Wearables','Flowers & Gifts'];
$product=['name'=>'','category'=>$categories[0],'description'=>'','medium_price'=>'','large_price'=>'','image'=>'assets/images/hero-sunflower-bag.jpg','stock'=>20,'is_featured'=>0,'status'=>'active'];
if ($editing) { $stmt=db()->prepare('SELECT * FROM products WHERE id=?'); $stmt->execute([$id]); $found=$stmt->fetch(); if (!$found) { flash('danger','Product not found.'); redirect('admin/products.php'); } $product=$found; }
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $product['name']=trim((string)($_POST['name']??'')); $product['category']=(string)($_POST['category']??$categories[0]); $product['description']=trim((string)($_POST['description']??''));
    $product['medium_price']=(float)($_POST['medium_price']??0); $product['large_price']=(float)($_POST['large_price']??0); $product['stock']=max(0,(int)($_POST['stock']??0)); $product['is_featured']=isset($_POST['is_featured'])?1:0; $product['status']=($_POST['status']??'active')==='inactive'?'inactive':'active';
    if ($product['name']==='') $errors[]='Product name is required.';
    if (!in_array($product['category'],$categories,true)) $errors[]='Choose a valid category.';
    if ($product['medium_price']<=0 || $product['large_price']<=0) $errors[]='Enter a valid price for both sizes.';
    if ($product['large_price']<$product['medium_price']) $errors[]='Large size price should be equal to or higher than Medium.';
    $imagePath=$product['image'];
    if (!empty($_FILES['image']['name'])) {
        if ($_FILES['image']['error']!==UPLOAD_ERR_OK) $errors[]='Image upload failed.';
        elseif ($_FILES['image']['size']>5*1024*1024) $errors[]='Image must be 5 MB or smaller.';
        else {
            $mime=(new finfo(FILEINFO_MIME_TYPE))->file($_FILES['image']['tmp_name']);
            $ext=match($mime){'image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp',default=>''};
            if (!$ext) $errors[]='Use a JPG, PNG or WEBP image.';
            else {
                $uploadDir=APP_ROOT.'/uploads'; if (!is_dir($uploadDir)) mkdir($uploadDir,0755,true);
                $filename='product-'.bin2hex(random_bytes(10)).'.'.$ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'],$uploadDir.'/'.$filename)) $imagePath='uploads/'.$filename;
                else $errors[]='Could not save the uploaded image. Check folder permissions.';
            }
        }
    }
    if (!$errors) {
        if ($editing) {
            $stmt=db()->prepare('UPDATE products SET name=?,category=?,description=?,medium_price=?,large_price=?,image=?,stock=?,is_featured=?,status=? WHERE id=?');
            $stmt->execute([$product['name'],$product['category'],$product['description'],$product['medium_price'],$product['large_price'],$imagePath,$product['stock'],$product['is_featured'],$product['status'],$id]);
            flash('success','Product details updated successfully.');
        } else {
            $stmt=db()->prepare('INSERT INTO products (name,category,description,medium_price,large_price,image,stock,is_featured,status) VALUES (?,?,?,?,?,?,?,?,?)');
            $stmt->execute([$product['name'],$product['category'],$product['description'],$product['medium_price'],$product['large_price'],$imagePath,$product['stock'],$product['is_featured'],$product['status']]);
            flash('success','New product added to your store.');
        }
        redirect('admin/products.php');
    }
    $product['image']=$imagePath;
}
$adminPage='products'; $adminTitle=$editing?'Edit product':'Add product'; include __DIR__.'/_header.php';
?>
<div class="form-back-row"><a href="<?= url('admin/products.php') ?>"><i class="bi bi-arrow-left"></i> Back to products</a><span>All prices are in Pakistani Rupees (PKR).</span></div><section class="admin-panel product-editor"><div class="panel-heading"><div><span class="eyebrow">PRODUCT DETAILS</span><h3><?= $editing?'Make a little edit':'Add a new treasure' ?></h3></div><span class="panel-tag">✿ Handmade collection</span></div><?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div><?php endif; ?><form method="post" enctype="multipart/form-data"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><div class="row g-4"><div class="col-lg-8"><div class="row g-3"><div class="col-12"><label class="form-label">Product name *</label><input class="form-control" name="name" required value="<?= e($product['name']) ?>" placeholder="e.g. Daisy Crochet Mini Bag"></div><div class="col-md-6"><label class="form-label">Collection *</label><select name="category" class="form-select"><?php foreach ($categories as $cat): ?><option value="<?= e($cat) ?>" <?= $product['category']===$cat?'selected':'' ?>><?= e($cat) ?></option><?php endforeach; ?></select></div><div class="col-md-6"><label class="form-label">Stock quantity</label><input class="form-control" type="number" name="stock" min="0" value="<?= (int)$product['stock'] ?>"></div><div class="col-md-6"><label class="form-label">Medium price (PKR) *</label><div class="input-group"><span class="input-group-text">Rs.</span><input class="form-control" type="number" name="medium_price" min="1" step="1" required value="<?= e((string)$product['medium_price']) ?>"></div></div><div class="col-md-6"><label class="form-label">Large price (PKR) *</label><div class="input-group"><span class="input-group-text">Rs.</span><input class="form-control" type="number" name="large_price" min="1" step="1" required value="<?= e((string)$product['large_price']) ?>"></div></div><div class="col-12"><label class="form-label">Description</label><textarea class="form-control" rows="4" name="description" placeholder="A lovely description of this handmade piece..."><?= e($product['description']) ?></textarea></div><div class="col-md-6"><label class="form-label">Visibility</label><select class="form-select" name="status"><option value="active" <?= $product['status']==='active'?'selected':'' ?>>Active — visible in shop</option><option value="inactive" <?= $product['status']==='inactive'?'selected':'' ?>>Inactive — hidden from shop</option></select></div><div class="col-md-6 d-flex align-items-end"><div class="form-check featured-check"><input class="form-check-input" type="checkbox" id="featured" name="is_featured" <?= $product['is_featured']?'checked':'' ?>><label class="form-check-label" for="featured"><i class="bi bi-stars"></i> Feature this product on the shop</label></div></div></div></div><div class="col-lg-4"><div class="upload-preview"><img src="<?= image_url($product['image']) ?>" alt="Current product image" id="imagePreview"><div class="upload-copy"><strong>Product photograph</strong><small>JPG, PNG or WEBP · max 5 MB</small><label for="productImage" class="btn btn-outline-plum btn-sm"><i class="bi bi-cloud-arrow-up me-1"></i> Choose image</label><input class="visually-hidden" type="file" id="productImage" name="image" accept="image/jpeg,image/png,image/webp"></div></div><div class="size-preview mt-3"><strong>Customer size options</strong><div><span>Medium</span><b>Rs. <?= e((string)$product['medium_price']) ?></b></div><div><span>Large</span><b>Rs. <?= e((string)$product['large_price']) ?></b></div></div></div><div class="col-12"><button class="btn btn-plum btn-lg" type="submit"><i class="bi bi-check2-circle me-2"></i> <?= $editing?'Save changes':'Add product' ?></button><a class="btn btn-light ms-2" href="<?= url('admin/products.php') ?>">Cancel</a></div></div></form></section>
<?php include __DIR__.'/_footer.php'; ?>
