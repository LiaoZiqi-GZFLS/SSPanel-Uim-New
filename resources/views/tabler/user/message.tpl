{include file='user/header.tpl'}

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header d-print-none text-white">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        <span class="home-title">操作结果</span>
                    </h2>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="container-xl">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="card">
                        <div class="card-body text-center py-5">
                            {if $message_type == 'success'}
                                <div class="mb-4">
                                    <i class="ti ti-check-circle text-success" style="font-size: 4rem;"></i>
                                </div>
                                <h3 class="mb-2 text-success">操作成功</h3>
                            {else}
                                <div class="mb-4">
                                    <i class="ti ti-x-circle text-danger" style="font-size: 4rem;"></i>
                                </div>
                                <h3 class="mb-2 text-danger">操作失败</h3>
                            {/if}
                            <p class="text-muted mb-5">{$message}</p>
                            <div class="d-flex justify-content-center gap-3">
                                <a href="/user" class="btn btn-primary">
                                    <i class="ti ti-home"></i> 返回用户中心
                                </a>
                                <a href="/user/clash_merge/edit" class="btn btn-secondary">
                                    <i class="ti ti-edit"></i> 继续编辑
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{include file='user/footer.tpl'}