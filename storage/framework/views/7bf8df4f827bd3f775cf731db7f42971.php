<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .fim-wrap {
            background-color: #f3f5f9;
            min-height: 100vh;
            padding: 24px 14px 40px;
            font-size: 14px;
            line-height: 1.45;
            zoom: 0.95;
        }
        .fim-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .fim-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 18px;
        }
        .fim-title {
            font-size: 26px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            line-height: 1.2;
        }
        .fim-metrics-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }
        @media (max-width: 900px) {
            .fim-metrics-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 560px) {
            .fim-metrics-grid {
                grid-template-columns: 1fr;
            }
        }
        .fim-stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .fim-stat-icon {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            flex-shrink: 0;
        }
        .fim-stat-icon svg {
            width: 19px;
            height: 19px;
        }
        .fim-stat-label {
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
            margin: 0;
        }
        .fim-stat-value {
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
            margin: 2px 0 0;
            line-height: 1.2;
        }
        .fim-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
            overflow: visible;
        }
        .fim-toolbar {
            padding: 14px 18px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .fim-search-box {
            position: relative;
            flex: 1 1 240px;
            max-width: 330px;
        }
        .fim-search-icon {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            width: 15px;
            height: 15px;
            color: #94a3b8;
            pointer-events: none;
        }
        .fim-search-input {
            width: 100%;
            min-height: 36px;
            padding: 6px 10px 6px 34px !important;
            font-size: 13px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 9px !important;
            color: #0f172a !important;
            background: #ffffff !important;
        }
        .fim-filter-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
        }
        .fim-select {
            min-height: 36px;
            font-size: 13px !important;
            padding: 6px 28px 6px 10px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 9px !important;
            color: #334155 !important;
            background-color: #ffffff !important;
        }
        .fim-btn-primary {
            min-height: 36px;
            background-color: #4f46e5;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 9px;
            border: none;
            cursor: pointer;
        }
        .fim-btn-primary:hover {
            background-color: #4338ca;
        }
        .fim-table-wrap {
            width: 100%;
            overflow-x: auto;
        }
        .fim-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            text-align: left;
        }
        .fim-table thead th {
            background-color: #f8fafc;
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 11px 18px;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }
        .fim-table tbody td {
            padding: 13px 18px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            color: #1e293b;
        }
        .fim-table tbody tr:hover {
            background-color: #f8fafc;
        }
        .fim-user-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .fim-avatar {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background-color: #eef2ff;
            color: #4338ca;
            font-weight: 700;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .fim-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }
        .fim-pill-green {
            background-color: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }
        .fim-pill-amber {
            background-color: #fffbeb;
            color: #d97706;
            border: 1px solid #fde68a;
        }
        .fim-pill-red {
            background-color: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        .fim-pill-blue {
            background-color: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
        }
        .fim-pill-slate {
            background-color: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }
        .fim-dots-btn {
            background: transparent;
            border: none;
            color: #64748b;
            font-size: 16px;
            line-height: 1;
            padding: 5px 9px;
            border-radius: 7px;
            cursor: pointer;
        }
        .fim-dots-btn:hover {
            background-color: #f1f5f9;
            color: #0f172a;
        }
        .fim-dropdown {
            position: absolute;
            right: 18px;
            margin-top: 4px;
            width: 180px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
            padding: 5px 0;
            z-index: 40;
            text-align: left;
        }
        .fim-dropdown.hidden {
            display: none;
        }
        .fim-dropdown-item {
            display: block;
            width: 100%;
            text-align: left;
            background: transparent;
            border: none;
            padding: 8px 12px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .fim-dropdown-item:hover {
            background-color: #f8fafc;
        }
        .fim-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 60;
        }
        .fim-modal-backdrop.hidden {
            display: none;
        }
        .fim-modal-card {
            background: #ffffff;
            border-radius: 14px;
            max-width: 420px;
            width: 100%;
            padding: 20px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2);
        }
        .fim-alert {
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 14px;
        }
        .fim-alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }
        .fim-alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }
    </style>

    <div class="fim-wrap">
        <div class="fim-container">

            
            <div class="fim-header">
                <div>
                    <h2 class="fim-title">User Management</h2>
                </div>
            </div>

            
            <?php if(session('status')): ?>
                <div class="fim-alert fim-alert-success"><?php echo e(session('status')); ?></div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="fim-alert fim-alert-error"><?php echo e(session('error')); ?></div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="fim-alert fim-alert-error">
                    <ul style="margin: 0; padding-left: 18px;">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            
            <div class="fim-metrics-grid">
                <div class="fim-stat-card">
                    <div class="fim-stat-icon" style="background-color: #4f46e5;">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <p class="fim-stat-label">Total Users</p>
                        <p class="fim-stat-value"><?php echo e($metrics['total']); ?></p>
                    </div>
                </div>

                <div class="fim-stat-card">
                    <div class="fim-stat-icon" style="background-color: #10b981;">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="fim-stat-label">Approved Users</p>
                        <p class="fim-stat-value"><?php echo e($metrics['approved']); ?></p>
                    </div>
                </div>

                <div class="fim-stat-card">
                    <div class="fim-stat-icon" style="background-color: #f59e0b;">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="fim-stat-label">Pending Approval</p>
                        <p class="fim-stat-value"><?php echo e($metrics['pending']); ?></p>
                    </div>
                </div>

                <div class="fim-stat-card">
                    <div class="fim-stat-icon" style="background-color: #ef4444;">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                    </div>
                    <div>
                        <p class="fim-stat-label">Suspended Users</p>
                        <p class="fim-stat-value"><?php echo e($metrics['suspended']); ?></p>
                    </div>
                </div>
            </div>

            
            <div class="fim-card">

                
                <form method="GET" action="<?php echo e(route('admin.users.index')); ?>" class="fim-toolbar">
                    <div class="fim-search-box">
                        <svg class="fim-search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" id="fimSearchInput" name="search" value="<?php echo e($filters['search']); ?>"
                            placeholder="Search name or email..." autocomplete="off" class="fim-search-input">
                    </div>

                    <div class="fim-filter-group">
                        <select name="status" onchange="this.form.submit()" class="fim-select">
                            <option value="all" <?php if($filters['status'] === 'all'): echo 'selected'; endif; ?>>All Status</option>
                            <option value="pending" <?php if($filters['status'] === 'pending'): echo 'selected'; endif; ?>>Pending</option>
                            <option value="approved" <?php if($filters['status'] === 'approved'): echo 'selected'; endif; ?>>Approved</option>
                            <option value="rejected" <?php if($filters['status'] === 'rejected'): echo 'selected'; endif; ?>>Rejected</option>
                            <option value="suspended" <?php if($filters['status'] === 'suspended'): echo 'selected'; endif; ?>>Suspended</option>
                        </select>

                        <select name="role" onchange="this.form.submit()" class="fim-select">
                            <option value="all" <?php if($filters['role'] === 'all'): echo 'selected'; endif; ?>>All Roles</option>
                            <option value="admin" <?php if($filters['role'] === 'admin'): echo 'selected'; endif; ?>>Admin</option>
                            <option value="staff" <?php if($filters['role'] === 'staff'): echo 'selected'; endif; ?>>Staff</option>
                            <option value="not_assigned" <?php if($filters['role'] === 'not_assigned'): echo 'selected'; endif; ?>>Not Assigned</option>
                        </select>

                        <select name="sort" onchange="this.form.submit()" class="fim-select">
                            <option value="newest" <?php if($filters['sort'] === 'newest'): echo 'selected'; endif; ?>>Sort: Newest</option>
                            <option value="oldest" <?php if($filters['sort'] === 'oldest'): echo 'selected'; endif; ?>>Sort: Oldest</option>
                            <option value="name_asc" <?php if($filters['sort'] === 'name_asc'): echo 'selected'; endif; ?>>Sort: Name A–Z</option>
                            <option value="name_desc" <?php if($filters['sort'] === 'name_desc'): echo 'selected'; endif; ?>>Sort: Name Z–A</option>
                        </select>

                        <?php if($filters['search'] !== '' || $filters['status'] !== 'all' || $filters['role'] !== 'all' || $filters['sort'] !== 'newest'): ?>
                            <a href="<?php echo e(route('admin.users.index')); ?>" style="font-size: 13px; color: #64748b; text-decoration: none; padding: 6px 5px;">
                                Reset
                            </a>
                        <?php endif; ?>
                    </div>
                </form>

                
                <div class="fim-table-wrap">
                    <table class="fim-table" id="fimUsersTable">
                        <thead>
                            <tr>
                                <th>User Details</th>
                                <th>Assigned Role</th>
                                <th>Email Status</th>
                                <th>Account Status</th>
                                <th>Registered Date</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="fimUsersTbody">
                            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $managedUser): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $status = strtolower((string) ($managedUser->status ?? 'pending'));
                                    $role = strtolower((string) ($managedUser->role ?? ''));
                                    $isSelf = Auth::id() === $managedUser->id;
                                    $initials = strtoupper(substr($managedUser->name, 0, 2));
                                    $updateUrl = route('admin.users.updateStatus', $managedUser);
                                ?>
                                <tr class="fim-user-row"
                                    data-name="<?php echo e(strtolower($managedUser->name)); ?>"
                                    data-email="<?php echo e(strtolower($managedUser->email)); ?>">
                                    <td>
                                        <div class="fim-user-cell">
                                            <div class="fim-avatar"><?php echo e($initials); ?></div>
                                            <div>
                                                <div style="font-weight: 600; color: #0f172a;"><?php echo e($managedUser->name); ?></div>
                                                <div style="font-size: 12px; color: #64748b;"><?php echo e($managedUser->email); ?></div>
                                                <div style="font-size: 12px; color: #94a3b8;">Windows: <?php echo e($managedUser->windows_account ?: 'Not set'); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if($role === 'admin'): ?>
                                            <span class="fim-pill fim-pill-blue">Admin</span>
                                        <?php elseif($role === 'staff'): ?>
                                            <span class="fim-pill fim-pill-slate">Staff</span>
                                        <?php else: ?>
                                            <span class="fim-pill fim-pill-amber">Not Assigned</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="fim-pill fim-pill-blue">&#10003; Verified</span>
                                    </td>
                                    <td>
                                        <?php if($status === 'approved'): ?>
                                            <span class="fim-pill fim-pill-green">&#10003; Approved</span>
                                        <?php elseif($status === 'pending'): ?>
                                            <span class="fim-pill fim-pill-amber">&#9679; Pending</span>
                                        <?php elseif($status === 'rejected'): ?>
                                            <span class="fim-pill fim-pill-red">&times; Rejected</span>
                                        <?php else: ?>
                                            <span class="fim-pill fim-pill-red">&times; Suspended</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="color: #475569; font-size: 12px;">
                                        <?php echo e(optional($managedUser->created_at)->format('F j, Y') ?? '-'); ?>

                                    </td>
                                    <td style="text-align: right; position: relative;">
                                        <?php if($isSelf): ?>
                                            <span style="font-size: 12px; color: #94a3b8; font-style: italic;">Current Admin</span>
                                        <?php endif; ?>
                                            <div style="display: inline-block; text-align: left;">
                                                <button type="button" onclick="toggleDropdown('menu-<?php echo e($managedUser->id); ?>')" class="fim-dots-btn" aria-label="Actions">
                                                    &#8942;
                                                </button>
                                                <div id="menu-<?php echo e($managedUser->id); ?>" class="fim-dropdown hidden">
                                                    <button type="button"
                                                        onclick="openDetailsModal(<?php echo \Illuminate\Support\Js::from($managedUser->name)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($managedUser->email)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from(ucfirst($status))->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($role ? ucfirst($role) : 'Not Assigned')->toHtml() ?>, <?php echo \Illuminate\Support\Js::from(optional($managedUser->created_at)->format('F j, Y H:i') ?? '-')->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($managedUser->windows_account ?: 'Not set')->toHtml() ?>)"
                                                        class="fim-dropdown-item" style="color: #334155;">
                                                        Review Details
                                                    </button>

                                                    <button type="button"
                                                        onclick="openWindowsModal(<?php echo \Illuminate\Support\Js::from($updateUrl)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($managedUser->name)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from((string) $managedUser->windows_account)->toHtml() ?>)"
                                                        class="fim-dropdown-item" style="color: #334155;">
                                                        Set Windows Account
                                                    </button>

                                                    <?php if($isSelf): ?>
                                                        
                                                    <?php elseif($status === 'pending'): ?>
                                                        <button type="button"
                                                            onclick="openRoleModal('approve', <?php echo \Illuminate\Support\Js::from($updateUrl)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($managedUser->name)->toHtml() ?>, 'staff')"
                                                            class="fim-dropdown-item" style="color: #059669;">
                                                            Assign Role &amp; Approve
                                                        </button>
                                                        <form method="POST" action="<?php echo e($updateUrl); ?>" onsubmit="return confirm('Reject account for <?php echo e(addslashes($managedUser->email)); ?>?');">
                                                            <?php echo csrf_field(); ?>
                                                            <?php echo method_field('PATCH'); ?>
                                                            <input type="hidden" name="action" value="reject">
                                                            <button type="submit" class="fim-dropdown-item" style="color: #dc2626;">
                                                                Reject Account
                                                            </button>
                                                        </form>
                                                    <?php elseif($status === 'approved'): ?>
                                                        <button type="button"
                                                            onclick="openRoleModal('change_role', <?php echo \Illuminate\Support\Js::from($updateUrl)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($managedUser->name)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($role ?: 'staff')->toHtml() ?>)"
                                                            class="fim-dropdown-item" style="color: #4f46e5;">
                                                            Change Role
                                                        </button>
                                                        <form method="POST" action="<?php echo e($updateUrl); ?>" onsubmit="return confirm('Suspend account for <?php echo e(addslashes($managedUser->email)); ?>?');">
                                                            <?php echo csrf_field(); ?>
                                                            <?php echo method_field('PATCH'); ?>
                                                            <input type="hidden" name="action" value="suspend">
                                                            <button type="submit" class="fim-dropdown-item" style="color: #dc2626;">
                                                                Suspend Account
                                                            </button>
                                                        </form>
                                                    <?php elseif($status === 'suspended' || $status === 'rejected'): ?>
                                                        <form method="POST" action="<?php echo e($updateUrl); ?>" onsubmit="return confirm('Reactivate account for <?php echo e(addslashes($managedUser->email)); ?>?');">
                                                            <?php echo csrf_field(); ?>
                                                            <?php echo method_field('PATCH'); ?>
                                                            <input type="hidden" name="action" value="reactivate">
                                                            <button type="submit" class="fim-dropdown-item" style="color: #059669;">
                                                                Reactivate Account
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr id="fimServerEmptyRow">
                                    <td colspan="6" style="padding: 36px 18px; text-align: center; color: #64748b;">
                                        No verified users match the current filter.
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <tr id="fimLiveEmptyRow" style="display: none;">
                                <td colspan="6" style="padding: 36px 18px; text-align: center; color: #64748b;">
                                    No matching users in current view.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <?php if($users->hasPages()): ?>
                    <div style="padding: 12px 18px; border-top: 1px solid #e2e8f0; background: #f8fafc;">
                        <?php echo e($users->links()); ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <div id="detailsModal" class="fim-modal-backdrop hidden">
        <div class="fim-modal-card">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #0f172a;">User Details</h3>
                <button type="button" onclick="closeModal('detailsModal')" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
            </div>
            <div style="font-size: 13px; display: flex; flex-direction: column; gap: 9px;">
                <div style="display: flex; justify-content: space-between;"><span style="color: #64748b;">Name</span><strong id="dName" style="color: #0f172a;"></strong></div>
                <div style="display: flex; justify-content: space-between;"><span style="color: #64748b;">Email</span><strong id="dEmail" style="color: #0f172a;"></strong></div>
                <div style="display: flex; justify-content: space-between;"><span style="color: #64748b;">Account Status</span><strong id="dStatus" style="color: #0f172a;"></strong></div>
                <div style="display: flex; justify-content: space-between;"><span style="color: #64748b;">Assigned Role</span><strong id="dRole" style="color: #0f172a;"></strong></div>
                <div style="display: flex; justify-content: space-between;"><span style="color: #64748b;">Windows Account</span><strong id="dWindows" style="color: #0f172a;"></strong></div>
                <div style="display: flex; justify-content: space-between;"><span style="color: #64748b;">Registered Date</span><strong id="dDate" style="color: #0f172a;"></strong></div>
            </div>
            <div style="display: flex; justify-content: flex-end; margin-top: 18px;">
                <button type="button" onclick="closeModal('detailsModal')" style="min-height: 36px; padding: 6px 14px; border-radius: 9px; border: 1px solid #cbd5e1; background: #f8fafc; color: #334155; font-size: 13px; font-weight: 600; cursor: pointer;">Close</button>
            </div>
        </div>
    </div>

    
    <div id="roleModal" class="fim-modal-backdrop hidden">
        <form id="roleForm" method="POST" class="fim-modal-card">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>
            <input type="hidden" name="action" id="roleActionInput" value="approve">

            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                <h3 id="roleModalTitle" style="margin: 0; font-size: 16px; font-weight: 700; color: #0f172a;">Assign Role &amp; Approve</h3>
                <button type="button" onclick="closeModal('roleModal')" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
            </div>

            <p style="margin: 0 0 12px; font-size: 13px; color: #475569;">Select a role for <strong id="roleUserName"></strong>:</p>

            <label for="roleSelect" style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b; margin-bottom: 5px;">Role</label>
            <select id="roleSelect" name="role" required class="fim-select" style="width: 100%; margin-bottom: 16px;">
                <option value="staff">Staff</option>
                <option value="admin">Admin</option>
            </select>

            <div style="display: flex; justify-content: flex-end; gap: 7px;">
                <button type="button" onclick="closeModal('roleModal')" style="min-height: 36px; padding: 6px 14px; border-radius: 9px; border: 1px solid #cbd5e1; background: #f8fafc; color: #334155; font-size: 13px; font-weight: 600; cursor: pointer;">Cancel</button>
                <button type="submit" id="roleSubmitBtn" class="fim-btn-primary">Confirm</button>
            </div>
        </form>
    </div>

    
    <div id="windowsModal" class="fim-modal-backdrop hidden">
        <form id="windowsForm" method="POST" class="fim-modal-card">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>
            <input type="hidden" name="action" value="set_windows_account">

            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #0f172a;">Set Windows Account</h3>
                <button type="button" onclick="closeModal('windowsModal')" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
            </div>

            <p style="margin: 0 0 12px; font-size: 13px; color: #475569;">Windows account used by <strong id="windowsUserName"></strong> on this computer:</p>

            <label for="windowsInput" style="display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b; margin-bottom: 5px;">Windows Account</label>
            <input type="text" id="windowsInput" name="windows_account" maxlength="100" autocomplete="off" placeholder="e.g. qimy" class="fim-select" style="width: 100%; margin-bottom: 6px;">
            <p style="margin: 0 0 16px; font-size: 12px; color: #94a3b8;">Leave empty to remove the mapping.</p>

            <div style="display: flex; justify-content: flex-end; gap: 7px;">
                <button type="button" onclick="closeModal('windowsModal')" style="min-height: 36px; padding: 6px 14px; border-radius: 9px; border: 1px solid #cbd5e1; background: #f8fafc; color: #334155; font-size: 13px; font-weight: 600; cursor: pointer;">Cancel</button>
                <button type="submit" class="fim-btn-primary">Save</button>
            </div>
        </form>
    </div>

    <script>
        function toggleDropdown(id) {
            document.querySelectorAll('.fim-dropdown').forEach(el => {
                if (el.id !== id) el.classList.add('hidden');
            });
            const menu = document.getElementById(id);
            if (menu) menu.classList.toggle('hidden');
        }

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.fim-dropdown') && !e.target.closest('.fim-dots-btn')) {
                document.querySelectorAll('.fim-dropdown').forEach(el => el.classList.add('hidden'));
            }
        });

        function openWindowsModal(url, userName, current) {
            document.getElementById('windowsForm').action = url;
            document.getElementById('windowsUserName').textContent = userName;
            document.getElementById('windowsInput').value = current || '';
            document.getElementById('windowsModal').classList.remove('hidden');
            document.querySelectorAll('.fim-dropdown').forEach(el => el.classList.add('hidden'));
        }

        function openDetailsModal(name, email, status, role, date, windowsAccount) {
            document.getElementById('dName').textContent = name;
            document.getElementById('dEmail').textContent = email;
            document.getElementById('dStatus').textContent = status;
            document.getElementById('dRole').textContent = role;
            document.getElementById('dDate').textContent = date;
            document.getElementById('dWindows').textContent = windowsAccount;
            document.getElementById('detailsModal').classList.remove('hidden');
            document.querySelectorAll('.fim-dropdown').forEach(el => el.classList.add('hidden'));
        }

        function openRoleModal(action, url, userName, currentRole) {
            document.getElementById('roleForm').action = url;
            document.getElementById('roleActionInput').value = action;
            document.getElementById('roleUserName').textContent = userName;
            document.getElementById('roleSelect').value = currentRole || 'staff';
            document.getElementById('roleModalTitle').textContent = action === 'approve'
                ? 'Assign Role & Approve'
                : 'Change User Role';
            document.getElementById('roleSubmitBtn').textContent = action === 'approve'
                ? 'Approve User'
                : 'Save Role';
            document.getElementById('roleModal').classList.remove('hidden');
            document.querySelectorAll('.fim-dropdown').forEach(el => el.classList.add('hidden'));
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }

        const searchInput = document.getElementById('fimSearchInput');
        const tbody = document.getElementById('fimUsersTbody');
        const liveEmptyRow = document.getElementById('fimLiveEmptyRow');

        if (searchInput && tbody) {
            const rows = Array.from(tbody.querySelectorAll('tr.fim-user-row'));
            rows.forEach((row, idx) => {
                row.dataset.origIndex = String(idx);
            });

            function applyInstantTableFilter() {
                const q = searchInput.value.trim().toLowerCase();

                const matched = [];
                const unmatched = [];

                rows.forEach((row) => {
                    const name = (row.dataset.name || '').toLowerCase();
                    const email = (row.dataset.email || '').toLowerCase();

                    if (!q) {
                        row.style.display = '';
                        matched.push({ row, rank: 99, orig: Number(row.dataset.origIndex) });
                        return;
                    }

                    const startsWithName = name.startsWith(q);
                    const includesName = name.includes(q);
                    const includesEmail = email.includes(q);

                    if (startsWithName || includesName || includesEmail) {
                        row.style.display = '';
                        let rank = 2;
                        if (startsWithName) rank = 0;
                        else if (includesName) rank = 1;
                        matched.push({ row, rank, orig: Number(row.dataset.origIndex) });
                    } else {
                        row.style.display = 'none';
                        unmatched.push(row);
                    }
                });

                if (!q) {
                    matched.sort((a, b) => a.orig - b.orig);
                } else {
                    matched.sort((a, b) => {
                        if (a.rank !== b.rank) return a.rank - b.rank;
                        return (a.row.dataset.name || '').localeCompare(b.row.dataset.name || '');
                    });
                }

                matched.forEach((item) => tbody.appendChild(item.row));
                unmatched.forEach((row) => tbody.appendChild(row));

                if (liveEmptyRow) {
                    tbody.appendChild(liveEmptyRow);
                    liveEmptyRow.style.display = (q && matched.length === 0) ? '' : 'none';
                }
            }

            searchInput.addEventListener('input', applyInstantTableFilter);
            if (searchInput.value.trim() !== '') {
                applyInstantTableFilter();
            }
        }
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\Users\arifq\fim_dashboard\resources\views/admin/users/index.blade.php ENDPATH**/ ?>