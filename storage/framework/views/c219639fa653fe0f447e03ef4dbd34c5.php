

<?php $__env->startSection('title', $event->title . ' - EvenTIfy'); ?>

<?php $__env->startSection('content'); ?>
<div class="event-detail">
    <div class="container">
        <div class="event-detail-grid">
            <!-- Main Content -->
            <div class="event-main">
                <!-- Image -->
                <div class="event-detail-image">
                    <?php if($event->image): ?>
                        <img src="<?php echo e(asset('storage/' . $event->image)); ?>" alt="<?php echo e($event->title); ?>">
                    <?php else: ?>
                        <div class="no-image-large">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Title & Badges -->
                <div class="event-detail-header">
                    <div class="badges">
                        <span class="badge badge-<?php echo e($event->type); ?>"><?php echo e(ucfirst($event->type)); ?></span>
                        <span class="badge badge-mode"><?php echo e(ucfirst($event->event_mode)); ?></span>
                    </div>
                    <h1><?php echo e($event->title); ?></h1>
                    <div class="event-stats">
                        <span><i class="fas fa-eye"></i> <?php echo e($event->views); ?> views</span>
                        <span><i class="fas fa-users"></i> <?php echo e($event->registrations->count()); ?> peserta</span>
                    </div>
                </div>

                <!-- Description -->
                <div class="event-detail-section">
                    <h2><i class="fas fa-info-circle"></i> Deskripsi Event</h2>
                    <div class="event-description">
                        <?php echo nl2br(e($event->description)); ?>

                    </div>
                </div>

                <!-- Event Info -->
                <div class="event-detail-section">
                    <h2><i class="fas fa-list"></i> Informasi Event</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <i class="fas fa-calendar"></i>
                            <div>
                                <strong>Tanggal</strong>
                                <span><?php echo e($event->event_date->format('d F Y')); ?></span>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <strong>Waktu</strong>
                                <span><?php echo e($event->event_date->format('H:i')); ?> WIB</span>
                            </div>
                        </div>
                        <?php if($event->event_mode == 'offline' && $event->location): ?>
                            <div class="info-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Lokasi</strong>
                                    <span><?php echo e($event->location); ?></span>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="info-item">
                            <i class="fas fa-building"></i>
                            <div>
                                <strong>Penyelenggara</strong>
                                <span><?php echo e($event->organizer); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->id == $event->user_id): ?>
                        <!-- Edit & Delete Buttons -->
                        <div class="event-actions">
                            <a href="<?php echo e(route('events.edit', $event)); ?>" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit Event
                            </a>
                            <form action="<?php echo e(route('events.destroy', $event)); ?>" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus event ini?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash"></i> Hapus Event
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="event-sidebar">
                <!-- Registration Card -->
                <div class="registration-card">
                    <h3>Daftar Event</h3>
                    
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->isPeserta()): ?>
                            <?php if($isRegistered): ?>
                                <div class="alert alert-info">
                                    <i class="fas fa-check-circle"></i>
                                    Anda sudah terdaftar
                                </div>
                            <?php else: ?>
                                <form action="<?php echo e(route('events.register', $event)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fas fa-user-plus"></i> Daftar Sekarang
                                    </button>
                                </form>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-info-circle"></i>
                                Hanya peserta yang dapat mendaftar event
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="text-center mb-3">Login untuk mendaftar event ini</p>
                        <a href="<?php echo e(route('login')); ?>" class="btn btn-primary btn-block">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    <?php endif; ?>

                    <?php if($event->registration_link): ?>
                        <hr>
                        <a href="<?php echo e($event->registration_link); ?>" target="_blank" class="btn btn-outline btn-block">
                            <i class="fas fa-external-link-alt"></i> Link Pendaftaran Eksternal
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Related Events -->
                <?php if($relatedEvents->count() > 0): ?>
                    <div class="related-events">
                        <h3>Event Terkait</h3>
                        <?php $__currentLoopData = $relatedEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('events.show', $related)); ?>" class="related-event-item">
                                <?php if($related->image): ?>
                                    <img src="<?php echo e(asset('storage/' . $related->image)); ?>" alt="<?php echo e($related->title); ?>">
                                <?php else: ?>
                                    <div class="no-image-small">
                                        <i class="fas fa-calendar"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="related-info">
                                    <h4><?php echo e(Str::limit($related->title, 50)); ?></h4>
                                    <span class="related-date">
                                        <i class="fas fa-calendar"></i>
                                        <?php echo e($related->event_date->format('d M Y')); ?>

                                    </span>
                                </div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/events/show.blade.php ENDPATH**/ ?>