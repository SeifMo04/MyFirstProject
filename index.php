<?php 
    include './inc/db.php';
    include './inc/form.php';
    include './inc/select.php';
    include './inc/db_close.php';
?>
<?php include_once './parts/header.php'; ?>
<div class="container">
    <div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-grey">
        <div class="col-md-5 p-lg-5 mx-auto my-5">
            <h1 class="display-4 fw-normal he">اربح مع سيف</h1>
            <p class="lead fw-normal he">باقي علي فتح التسجيل</p>
            <h3 id="countdown"></h3>
            <a class="btn btn-outline-secondary" href="#">للسحب ع رحله عمره مجانيه</a>
        </div>
    </div>
    <ul class="list-group">
        <li class="list-group-item rowli">السحب هيبقي لخمسه فائزين</li>
        <li class="list-group-item row-li">طريقه الدخول ف السحب </li>
        <li class="list-group-item rowli">فقط تابع البث و الصفحه</li>
        <li class="list-group-item row-li">ونشر رابط السحب </li>
        <li class="list-group-item rowli">والاعجاب ب الصفحه </li>
    </ul>
    <div class="position-relative">
        <div class="col-md-5 p-lg-5 mx-auto my-5">
            <form action="<?php $_SERVER['PHP_SELF'] ?>" method="post">
                <h3 class="h3f">الرجاء املي بياناتك</h3> 
                <div class="mb-3">
                    <label for="firstname" class="form-label">الاسم الاول</label>
                    <input name="firstname" type="text" class="form-control" id="firstname" value="<?php echo $firstname ?>"  placeholder=" الاسم الاول مثل احمد">
                    <div id="emailHelp" class="form-text error"><?php echo $errors['firstnameerror'] ?></div>
                </div>
                <div class="mb-3">
                    <label for="lastname" class="form-label">الاسم الثاني</label>
                    <input name="lastname" type="text" class="form-control" id="lastname" value="<?php echo $lastname ?>"  placeholder="الاسم الاخير مثل السنباطي">
                    <div id="emailHelp" class="form-text error"><?php echo $errors['lastnameerror'] ?></div>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">الايميل</label>
                    <input name="email" type="text" class="form-control" id="email" value="<?php echo $email ?>"  placeholder="الايميل مثل seif@gmail.com">
                    <div id="emailHelp" class="form-text error"><?php echo $errors['emailerror'] ?></div>
                </div>
                <button type="submit" name="submit"  class="btn btn-primary">ارسل</button>
            </form>
        </div>
    </div>
    <div class="loader-container">
        <div id="loader">
            <canvas id="circularLoader" width="200" height="200"></canvas>
        </div>
    </div>
    <div class="d-grid gap-2 col-6 mx-auto">
        <button id="winner" type="button" class="btn btn-primary" >اختيار الرابح</button>
    </div>
    <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalLabel">من اختاره الله هو </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php foreach ($users as $user):?>
                        <h1 class="modal-title desplay-1 text-center fs-5" id="modalLabel"><?php echo htmlspecialchars($user['firstname']) . " " . htmlspecialchars($user['lastname']) ;?></h1>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <div id="cards" class="row mb-5 pb-5">
        <?php foreach ($users as $user):?>
            <div class="col-sm-6">
                <div class="card mb-3 bg-light">
                    <div class="card-body">
                        <h5 class="card-title"> <?php echo htmlspecialchars($user['firstname']) . " " . htmlspecialchars($user['lastname']) ;?> </h5> 
                        <p class="card-text"><?php echo htmlspecialchars($user['email']) ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include_once './parts/footer.php'; ?>
