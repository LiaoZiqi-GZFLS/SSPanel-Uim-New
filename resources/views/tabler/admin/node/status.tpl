{include file='admin/header.tpl'}

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header d-print-none text-white">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        <span class="home-title">节点 #{$node->id} 状态信息</span>
                    </h2>
                    <div class="page-pretitle my-3">
                        <span class="home-subtitle">节点的详细状态信息</span>
                    </div>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <a href="/admin/node" class="btn btn-primary">
                            <i class="icon ti ti-arrow-left"></i>
                            返回节点列表
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="container-xl">
            <div class="row row-deck row-cards">
                <div class="col-md-6 col-sm-12">
                    <div class="card">
                        <div class="card-header card-header-light">
                            <h3 class="card-title">基本信息</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">节点ID</label>
                                <div class="col">
                                    <input type="text" class="form-control" value="{$node->id}" disabled>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">名称</label>
                                <div class="col">
                                    <input type="text" class="form-control" value="{$node->name}" disabled>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">地址</label>
                                <div class="col">
                                    <input type="text" class="form-control" value="{$node->server}" disabled>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">类型</label>
                                <div class="col">
                                    <input type="text" class="form-control" value="{$node->sort()}" disabled>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">启用状态</label>
                                <div class="col">
                                    <input type="text" class="form-control" value="{$node->type()}" disabled>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">等级</label>
                                <div class="col">
                                    <input type="text" class="form-control" value="{$node->node_class}" disabled>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">组别</label>
                                <div class="col">
                                    <input type="text" class="form-control" value="{$node->node_group}" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header card-header-light">
                            <h3 class="card-title">网络信息</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">IPv4地址</label>
                                <div class="col">
                                    <input type="text" class="form-control" value="{$node->ipv4}" disabled>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">IPv6地址</label>
                                <div class="col">
                                    <input type="text" class="form-control" value="{$node->ipv6}" disabled>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">连接类型</label>
                                <div class="col">
                                    <input type="text" class="form-control" value="{if $node->getConnectionTypeAttribute() === 2}双栈{elseif $node->getConnectionTypeAttribute() === 1}IPv6{else}IPv4{/if}" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="card">
                        <div class="card-header card-header-light">
                            <h3 class="card-title">在线状态</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">在线状态</label>
                                <div class="col">
                                    <input type="text" class="form-control" id="node-online-status" value="{if $node->getNodeOnlineStatus() === 1}在线{elseif $node->getNodeOnlineStatus() === 0}新节点{else}离线{/if}" disabled style="color: {if $node->getNodeOnlineStatus() === 1}green{elseif $node->getNodeOnlineStatus() === 0}orange{else}red{/if}">
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">心跳时间</label>
                                <div class="col">
                                    <input type="text" class="form-control" id="node-heartbeat-time" value="{if $node->node_heartbeat > 0}{$node->node_heartbeat|date_format:"%Y-%m-%d %H:%M:%S"}{else}未收到心跳{/if}" disabled>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">在线用户数</label>
                                <div class="col">
                                    <input type="text" class="form-control" id="node-online-user" value="{$node->online_user}" disabled>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">上次心跳距今</label>
                                <div class="col">
                                    <input type="text" class="form-control" id="node-heartbeat-diff" value="{$node->heartbeat_diff}" disabled>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">延迟测试</label>
                                <div class="col">
                                    <input type="text" class="form-control" id="node-latency" value="{$node->latency}" disabled style="color: {if $node->latency != '无法连通' && $node->latency != '无法解析域名' && $node->latency != 'N/A'}green{else}red{/if}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header card-header-light">
                            <h3 class="card-title">流量信息</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">已用流量</label>
                                <div class="col">
                                    <input type="text" class="form-control" value="{$node->node_bandwidth} GB" disabled>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">流量限制</label>
                                <div class="col">
                                    <input type="text" class="form-control" value="{if $node->node_bandwidth_limit > 0}{$node->node_bandwidth_limit} GB{else}无限制{/if}" disabled>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">剩余流量</label>
                                <div class="col">
                                    <input type="text" class="form-control" value="{if $node->node_bandwidth_limit > 0}{$node->node_bandwidth_limit - $node->node_bandwidth} GB{else}无限制{/if}" disabled style="color: {if $node->node_bandwidth_limit > 0 && ($node->node_bandwidth_limit - $node->node_bandwidth) < 10}red{else}green{/if}">
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">流量重置日</label>
                                <div class="col">
                                    <input type="text" class="form-control" value="{$node->bandwidthlimit_resetday} 号" disabled>
                                </div>
                            </div>
                            <div class="hr-text">
                                <span>性能信息</span>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">流量倍率</label>
                                <div class="col">
                                    <input type="text" class="form-control" value="{$node->traffic_rate}" disabled>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">动态倍率</label>
                                <div class="col">
                                    <input type="text" class="form-control" value="{$node->isDynamicRate()}" disabled>
                                </div>
                            </div>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label">速率限制</label>
                                <div class="col">
                                    <input type="text" class="form-control" value="{$node->node_speedlimit} Mbps" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // 使用Smarty变量获取节点ID
    const nodeId = {$node->id};
    
    // 更新节点状态
    function updateNodeStatus() {
        // 显示加载状态
        document.getElementById('node-latency').value = '测试中...';
        
        // 调用API获取节点状态，使用字符串拼接避免Smarty语法冲突
        fetch('/admin/node/' + nodeId + '/status/api')
            .then(response => response.json())
            .then(data => {
                if (data.ret === 1) {
                    // 更新在线状态
                    const onlineStatusInput = document.getElementById('node-online-status');
                    onlineStatusInput.value = data.data.online_status;
                    // 设置状态颜色
                    if (data.data.online_status === '在线') {
                        onlineStatusInput.style.color = 'green';
                    } else if (data.data.online_status === '新节点') {
                        onlineStatusInput.style.color = 'orange';
                    } else {
                        onlineStatusInput.style.color = 'red';
                    }
                    
                    // 更新在线用户数
                    document.getElementById('node-online-user').value = data.data.online_user;
                    
                    // 更新上次心跳距今
                    document.getElementById('node-heartbeat-diff').value = data.data.heartbeat_diff;
                    
                    // 更新延迟测试结果
                    const latencyInput = document.getElementById('node-latency');
                    latencyInput.value = data.data.latency;
                    // 设置延迟颜色
                    if (data.data.latency === '无法连通' || data.data.latency === '无法解析域名' || data.data.latency === 'N/A') {
                        latencyInput.style.color = 'red';
                    } else {
                        latencyInput.style.color = 'green';
                    }
                }
            })
            .catch(error => {
                console.error('Failed to update node status:', error);
                document.getElementById('node-latency').value = '更新失败';
                document.getElementById('node-latency').style.color = 'red';
            });
    }
    
    // 页面加载完成后立即更新一次
    window.addEventListener('DOMContentLoaded', updateNodeStatus);
    
    // 设置定时器，每5秒更新一次
    setInterval(updateNodeStatus, 5000);
</script>

{include file='admin/footer.tpl'}