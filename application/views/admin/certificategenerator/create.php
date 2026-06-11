<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-certificate"></i> AI Certificate Generator
        </h1>
    </section>
    
    <style>
        .certificate-preview {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 20px;
            margin-bottom: 20px;
            background-color: #f9f9f9;
        }
        .style-option {
            display: inline-block;
            margin-right: 10px;
            text-align: center;
            cursor: pointer;
        }
        .style-option img {
            border: 2px solid transparent;
            border-radius: 4px;
        }
        .style-option.selected img {
            border-color: #3c8dbc;
        }
        .style-option input[type="radio"] {
            display: none;
        }
        .style-label {
            display: block;
            margin-top: 5px;
            font-weight: normal;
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
                
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">
                            <i class="fa fa-edit"></i> Certificate Details
                        </h3>
                    </div>
                    <div class="box-body">
                        <form method="post" action="<?= site_url('admin/certificategenerator/generate') ?>">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Certificate Title*</label>
                                        <input type="text" name="title" class="form-control" required 
                                            value="<?= htmlspecialchars($params['title']) ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Recipient Name*</label>
                                        <input type="text" name="recipient_name" class="form-control" required 
                                            value="<?= htmlspecialchars($params['recipient_name']) ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Course Name*</label>
                                        <input type="text" name="course_name" class="form-control" required 
                                            value="<?= htmlspecialchars($params['course_name']) ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Date Issued*</label>
                                        <input type="date" name="date_issued" class="form-control" required 
                                            value="<?= htmlspecialchars($params['date_issued']) ?>">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Certificate ID</label>
                                        <input type="text" name="certificate_id" class="form-control" 
                                            value="<?= htmlspecialchars($params['certificate_id']) ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Signature Name</label>
                                        <input type="text" name="signature_name" class="form-control" 
                                            value="<?= htmlspecialchars($params['signature_name']) ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Signature Title</label>
                                        <input type="text" name="signature_title" class="form-control" 
                                            value="<?= htmlspecialchars($params['signature_title']) ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Additional Text</label>
                                        <textarea name="additional_text" class="form-control" rows="3"><?= 
                                            htmlspecialchars($params['additional_text']) ?></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <h4>Design Options</h4>
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Background Style</label><br>
                                        <?php foreach ($backgroundStyles as $key => $label): ?>
                                            <label class="style-option <?= $params['background_style'] === $key ? 'selected' : '' ?>">
                                                <input type="radio" name="background_style" value="<?= $key ?>" 
                                                    <?= $params['background_style'] === $key ? 'checked' : '' ?>>
                                                <img src="<?= base_url('assets/img/certificate/bg_' . $key . '.png') ?>" 
                                                    width="80" height="80" alt="<?= $label ?>">
                                                <span class="style-label"><?= $label ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Border Style</label><br>
                                        <?php foreach ($borderStyles as $key => $label): ?>
                                            <label class="style-option <?= $params['border_style'] === $key ? 'selected' : '' ?>">
                                                <input type="radio" name="border_style" value="<?= $key ?>" 
                                                    <?= $params['border_style'] === $key ? 'checked' : '' ?>>
                                                <img src="<?= base_url('assets/img/certificate/border_' . $key . '.png') ?>" 
                                                    width="80" height="80" alt="<?= $label ?>">
                                                <span class="style-label"><?= $label ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Font Style</label><br>
                                        <?php foreach ($fontStyles as $key => $label): ?>
                                            <label class="style-option <?= $params['font_style'] === $key ? 'selected' : '' ?>">
                                                <input type="radio" name="font_style" value="<?= $key ?>" 
                                                    <?= $params['font_style'] === $key ? 'checked' : '' ?>>
                                                <img src="<?= base_url('assets/img/certificate/font_' . $key . '.png') ?>" 
                                                    width="80" height="80" alt="<?= $label ?>">
                                                <span class="style-label"><?= $label ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-eye"></i> Preview Certificate
                                </button>
                                
                                <button type="submit" name="generate_ai" formaction="<?= site_url('admin/certificategenerator/generate_with_ai') ?>" 
                                    class="btn btn-success">
                                    <i class="fa fa-magic"></i> Generate with AI
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
$(document).ready(function() {
    // Style selection
    $('.style-option').click(function() {
        $(this).siblings().removeClass('selected');
        $(this).addClass('selected');
        $(this).find('input[type="radio"]').prop('checked', true);
    });
});
</script>