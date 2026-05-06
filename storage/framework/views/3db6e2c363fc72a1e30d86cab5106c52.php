

<?php $__env->startSection('title', 'Booking Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <!-- Card Header -->
                <div class="card-header gradient-bg">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 text-white">Booking Details</h4>
                        <a href="<?php echo e(route('hotels.index')); ?>" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Hotels
                        </a>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="card-body p-4">
                    <!-- Hotel Info -->
                    <div class="hotel-info mb-4">
                        <h5 class="hotel-name"><?php echo e($booking->hotel->name); ?></h5>
                        <p class="location mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <?php echo e($booking->hotel->location); ?>

                        </p>
                        <div class="badges">
                            <?php if($booking->hotel->has_medical_facilities): ?>
                                <span class="badge bg-success me-2">
                                    <i class="fas fa-medkit me-1"></i>Medical Facilities
                                </span>
                            <?php endif; ?>
                            <?php if($booking->hotel->wheelchair_accessible): ?>
                                <span class="badge bg-info">
                                    <i class="fas fa-wheelchair me-1"></i>Wheelchair Access
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Booking Info -->
                    <div class="booking-details">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">Check-in Date</label>
                                <p class="detail-text"><?php echo e($booking->check_in->format('M d, Y')); ?></p>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Check-out Date</label>
                                <p class="detail-text"><?php echo e($booking->check_out->format('M d, Y')); ?></p>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Number of Guests</label>
                                <p class="detail-text">
                                    <?php echo e($booking->guests); ?> <?php echo e(Str::plural('Guest', $booking->guests)); ?>

                                </p>
                            </div>

                            <?php if($booking->requirements): ?>
                                <div class="col-12">
                                    <label class="form-label">Special Requirements</label>
                                    <p class="detail-text requirements"><?php echo e($booking->requirements); ?></p>
                                </div>
                            <?php endif; ?>

                            <div class="col-12">
                                <div class="price-section">
                                    <label class="form-label">Total Price</label>
                                    <h3 class="price-text mb-1">৳<?php echo e(number_format($booking->total_price, 2)); ?></h3>
                                    <small class="text-muted">
                                        For <?php echo e($booking->check_in->diffInDays($booking->check_out)); ?> nights
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .gradient-bg {
        background: linear-gradient(to right, #dd2476, #ff512f);
    }
    .hotel-info {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 8px;
    }
    .hotel-name {
        color: #2d3436;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    .location {
        color: #636e72;
    }
    .form-label {
        color: #2d3436;
        font-weight: 500;
        font-size: 0.9rem;
    }
    .detail-text {
        font-size: 1.1rem;
        margin-bottom: 0;
    }
    .requirements {
        background: #fff3f7;
        padding: 1rem;
        border-radius: 8px;
        border-left: 4px solid #dd2476;
    }
    .price-section {
        background: #fff3f7;
        padding: 1.5rem;
        border-radius: 8px;
        text-align: center;
    }
    .price-text {
        color: #dd2476;
        font-weight: 600;
        font-size: 2rem;
    }
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\DELL\OneDrive\Desktop\medical\resources\views/medical/travel/booking-details.blade.php ENDPATH**/ ?>