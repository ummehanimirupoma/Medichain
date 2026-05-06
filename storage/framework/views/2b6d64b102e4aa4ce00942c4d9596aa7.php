

<?php $__env->startSection('title', 'Book Hotel - ' . $hotel->name); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .hotel-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .header {
        background: linear-gradient(to right, #dd2476, #ff512f);
        padding: 20px;
        color: white;
        border-radius: 10px 10px 0 0;
    }
    .price {
        font-size: 24px;
        color: #dd2476;
        font-weight: bold;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="hotel-card">
                <div class="header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0"><?php echo e($hotel->name); ?></h3>
                    <a href="<?php echo e(route('hotels.index')); ?>" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
                
                <div class="card-body p-4">
                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Hotel Info -->
                    <div class="mb-4">
                        <p><i class="fas fa-map-marker-alt me-2"></i><?php echo e($hotel->location); ?></p>
                        <p class="price mb-2">৳<?php echo e(number_format($hotel->price_per_night, 2)); ?> <small>/night</small></p>
                        <?php if($hotel->has_medical_facilities): ?>
                            <span class="badge bg-success me-2">Medical Facilities</span>
                        <?php endif; ?>
                        <?php if($hotel->wheelchair_accessible): ?>
                            <span class="badge bg-info">Wheelchair Access</span>
                        <?php endif; ?>
                    </div>

                    <!-- Booking Form -->
                    <form action="<?php echo e(route('hotels.book.store', $hotel->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Check-in Date</label>
                                <input type="date" name="check_in" class="form-control" 
                                    value="<?php echo e(old('check_in')); ?>"
                                    min="<?php echo e(date('Y-m-d')); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Check-out Date</label>
                                <input type="date" name="check_out" class="form-control" 
                                    value="<?php echo e(old('check_out')); ?>"
                                    min="<?php echo e(date('Y-m-d', strtotime('+1 day'))); ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Number of Guests</label>
                                <select name="guests" class="form-select">
                                    <?php for($i = 1; $i <= 4; $i++): ?>
                                        <option value="<?php echo e($i); ?>" <?php echo e(old('guests') == $i ? 'selected' : ''); ?>>
                                            <?php echo e($i); ?> <?php echo e(Str::plural('Guest', $i)); ?>

                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Special Requirements</label>
                                <textarea name="requirements" class="form-control" rows="3" 
                                    placeholder="Any medical requirements or special assistance needed?"><?php echo e(old('requirements')); ?></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-check me-2"></i>Confirm Booking
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DELL\OneDrive\Desktop\medical\resources\views/medical/travel/hotel-booking.blade.php ENDPATH**/ ?>