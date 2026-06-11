<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-certificate"></i> Certificate Generator
        </h1>
    </section>
    
    <style>
        .certificate-preview {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        .certificate-preview:hover {
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }
        .template-option {
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .template-option:hover {
            transform: translateY(-2px);
        }
        .template-selected {
            border: 2px solid #3c8dbc;
        }
    </style>
    
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <?= $this->session->flashdata('error') ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <?= $this->session->flashdata('success') ?>
                    </div>
                <?php endif; ?>
                
                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        <li class="active">
                            <a href="#create" data-toggle="tab">
                                <i class="fa fa-plus-circle"></i> Create Certificate
                            </a>
                        </li>
                        <li>
                            <a href="#past" data-toggle="tab">
                                <i class="fa fa-history"></i> Past Certificates
                            </a>
                        </li>
                    </ul>
                    
                    <div class="tab-content">
                        <div class="tab-pane active" id="create">
                            <div class="row">
                                <!-- Parameters Section -->
                                <div class="col-md-6">
                                    <div class="box box-primary">
                                        <div class="box-header with-border">
                                            <h3 class="box-title">
                                                <i class="fa fa-cog"></i> Certificate Details
                                            </h3>
                                        </div>
                                        <div class="box-body">
                                            <form method="post" action="<?= site_url('admin/certificate/generate_preview') ?>">
                                                <div class="form-group">
                                                    <label>Certificate Title</label>
                                                    <input type="text" name="title" class="form-control" 
                                                        value="<?= htmlspecialchars($params['title']) ?>">
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label>Student Name*</label>
                                                    <input type="text" name="student_name" class="form-control" required 
                                                        value="<?= htmlspecialchars($params['student_name']) ?>">
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label>Achievement*</label>
                                                    <textarea name="achievement" class="form-control" rows="2" required><?= htmlspecialchars($params['achievement']) ?></textarea>
                                                    <p class="help-block">Example: "Excellence in Mathematics" or "Perfect Attendance"</p>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label>Date</label>
                                                    <input type="date" name="date" class="form-control" 
                                                        value="<?= htmlspecialchars($params['date']) ?>">
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label>Signature</label>
                                                    <input type="text" name="signature" class="form-control" 
                                                        value="<?= htmlspecialchars($params['signature']) ?>" 
                                                        placeholder="Principal's Name or Teacher's Name">
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label>Custom Message</label>
                                                    <textarea name="custom_message" class="form-control" rows="3"><?= htmlspecialchars($params['custom_message']) ?></textarea>
                                                    <button type="submit" name="generate_ai_message" class="btn btn-default btn-sm">
                                                        <i class="fa fa-robot"></i> Generate AI Message
                                                    </button>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label>Template</label>
                                                    <div class="row">
                                                        <div class="col-md-4 template-option <?= $params['template'] === 'elegant' ? 'template-selected' : '' ?>">
                                                            <label class="block cursor-pointer">
                                                                <input type="radio" name="template" value="elegant" class="hidden" 
                                                                    <?= $params['template'] === 'elegant' ? 'checked' : '' ?>>
                                                                <div class="bg-white p-2 rounded border border-gray-200 text-center">
                                                                    <div class="h-24 bg-gradient-to-r from-gray-100 to-gray-200 mb-2 rounded"></div>
                                                                    <span class="text-sm">Elegant</span>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div class="col-md-4 template-option <?= $params['template'] === 'classic' ? 'template-selected' : '' ?>">
                                                            <label class="block cursor-pointer">
                                                                <input type="radio" name="template" value="classic" class="hidden" 
                                                                    <?= $params['template'] === 'classic' ? 'checked' : '' ?>>
                                                                <div class="bg-white p-2 rounded border border-gray-200 text-center">
                                                                    <div class="h-24 bg-gradient-to-r from-amber-50 to-amber-100 mb-2 rounded"></div>
                                                                    <span class="text-sm">Classic</span>
                                                                </div>
                                                            </label>
                                                        </div>
                                                        <div class="col-md-4 template-option <?= $params['template'] === 'modern' ? 'template-selected' : '' ?>">
                                                            <label class="block cursor-pointer">
                                                                <input type="radio" name="template" value="modern" class="hidden" 
                                                                    <?= $params['template'] === 'modern' ? 'checked' : '' ?>>
                                                                <div class="bg-white p-2 rounded border border-gray-200 text-center">
                                                                    <div class="h-24 bg-gradient-to-r from-blue-50 to-blue-100 mb-2 rounded"></div>
                                                                    <span class="text-sm">Modern</span>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <button type="submit" name="generate_preview" class="btn btn-primary">
                                                    <i class="fa fa-eye"></i> Generate Preview
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Preview Section -->
                                <div class="col-md-6">
                                    <div class="box box-success">
                                        <div class="box-header with-border">
                                            <h3 class="box-title">
                                                <i class="fa fa-image"></i> Certificate Preview
                                            </h3>
                                        </div>
                                        <div class="box-body">
                                            <?php if (!empty($previewImage)): ?>
                                                <div class="certificate-preview bg-white p-4 rounded-lg">
                                                    <img src="<?= $previewImage ?>" alt="Certificate Preview" class="w-full h-auto border border-gray-200">
                                                    
                                                    <div class="mt-3">
                                                        <form method="post" action="<?= site_url('admin/certificate/save_certificate') ?>" class="form-inline">
                                                            <button type="submit" class="btn btn-success mr-2">
                                                                <i class="fa fa-save"></i> Save Certificate
                                                            </button>
                                                            <button type="submit" formaction="<?= site_url('admin/certificate/download') ?>" class="btn btn-primary">
                                                                <i class="fa fa-download"></i> Download PDF
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <div class="text-center text-muted">
                                                    <i class="fa fa-certificate fa-4x mb-3"></i>
                                                    <p>Generate a preview to see the certificate design</p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="tab-pane" id="past">
                            <div class="box box-info">
                                <div class="box-header with-border">
                                    <h3 class="box-title">
                                        <i class="fa fa-history"></i> Past Certificates
                                    </h3>
                                </div>
                                <div class="box-body">
                                    <?php if (!empty($pastCertificates)): ?>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Student</th>
                                                        <th>Achievement</th>
                                                        <th>Date</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($pastCertificates as $cert): ?>
                                                        <tr>
                                                            <td><?= $cert['id'] ?></td>
                                                            <td><?= htmlspecialchars($cert['student_name']) ?></td>
                                                            <td><?= htmlspecialchars($cert['achievement']) ?></td>
                                                            <td><?= date('M j, Y', strtotime($cert['certificate_date'])) ?></td>
                                                            <td>
                                                                <form method="post" action="<?= site_url('admin/certificate/view_past/' . $cert['id']) ?>" class="form-inline">
                                                                    <button type="submit" class="btn btn-info btn-xs mr-1">
                                                                        <i class="fa fa-eye"></i> View
                                                                    </button>
                                                                    <button type="submit" formaction="<?= site_url('admin/certificate/download') ?>" class="btn btn-primary btn-xs">
                                                                        <i class="fa fa-download"></i> Download
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center text-muted">
                                            <i class="fa fa-inbox fa-3x mb-3"></i>
                                            <p>No past certificates found.</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
$(document).ready(function() {
    // Template selection
    $(document).on('click', '.template-option', function() {
        $('.template-option').removeClass('template-selected');
        $(this).addClass('template-selected');
        $(this).find('input[type="radio"]').prop('checked', true);
    });
});
</script>