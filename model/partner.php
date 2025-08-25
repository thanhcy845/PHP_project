<?php
$partners = mysqli_query($conn, "SELECT * FROM slides WHERE status = 3 ORDER BY id ASC");
if(mysqli_num_rows($partners) > 0):
?>
<div class="d-flex flex-wrap justify-content-center align-items-center">
    <?php while($partner = mysqli_fetch_assoc($partners)): ?>
    <div class="p-3">
        <img src="<?= htmlspecialchars($partner['image']) ?>" alt="Partner Logo" class="img-fluid" style="height: 80px; object-fit: contain; max-width: 150px;">
    </div>
    <?php endwhile; ?>
</div>
<?php endif; ?>