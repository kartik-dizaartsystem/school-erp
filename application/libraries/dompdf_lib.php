<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-certificate"></i> Certificate Preview
        </h1>
    </section>
    
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title">
                            <i class="fa fa-eye"></i> Preview of Your Certificate
                        </h3>
                        <div class="box-tools pull-right">
                            <a href="<?= site_url('admin/certificategenerator/download/pdf') ?>" class="btn btn-primary btn-sm">
                                <i class="fa fa-download"></i> Download PDF
                            </a>
                            <a href="<?= site_url('admin/certificategenerator/download/word') ?>" class="btn btn-success btn-sm">
                                <i class="fa fa-download"></i> Download Word
                            </a>
                        </div>
                    </div>
                    <div class="box-body">
                        <?= $preview_html ?>
                    </div>
                    <div class="box-footer">
                        <a href="<?= site_url('admin/certificategenerator') ?>" class="btn btn-default">
                            <i class="fa fa-edit"></i> Back to Editor
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>