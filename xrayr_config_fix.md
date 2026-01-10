# XrayR 节点连接失败问题分析与解决方案

## 问题描述

XrayR 节点连接 SSPanel-Uim 面板时出现错误：
```
Jan 10 02:27:19 lazyboneslzq XrayR[131510]: time="2026-01-10T02:27:19+08:00" level=panic msg="Panel Start failed: request `https://proxy.sustlzq.cn/mod_mu/nodes/1/info`  failed: {\"ret\":0,\"msg\":\"Invalid request.\"}, <nil>"
```

## 问题根源

根据对 SSPanel-Uim 代码的分析，`Invalid request.` 错误是由 `NodeToken` 中间件抛出的，验证失败的原因可能有以下几种：

### 1. 缺少或错误的 `key` 参数

XrayR 请求 SSPanel-Uim 时，必须在 URL 中包含正确的 `key` 参数，该参数对应 SSPanel-Uim 配置中的 `muKey`。

### 2. `muKey` 不匹配

XrayR 配置中的 `muKey` 必须与 SSPanel-Uim 配置中的 `muKey` 完全一致。

### 3. 主机名不匹配

SSPanel-Uim 会验证请求的 `Host` 头是否与配置中的 `webAPIUrl` 匹配。

### 4. 请求频率超限

如果请求过于频繁，可能会触发速率限制。

## 解决方案

### 1. 检查 SSPanel-Uim 配置

首先，确认 SSPanel-Uim 的配置（位于 `/home/ubuntu/TraeProjects/sspanel/config/.config.php`）：

```php
// WebAPI
$_ENV['webAPI'] = true;                // 是否开启WebAPI功能
$_ENV['webAPIUrl'] = $_ENV['baseUrl']; // WebAPI地址，如需和站点地址相同，请不要修改
$_ENV['muKey'] = 'sspanel_webapi_key_2026';           // WebAPI密钥，用于节点服务端与面板通信
```

### 2. 检查 XrayR 配置

确保 XrayR 配置文件中的以下字段与 SSPanel-Uim 配置匹配：

```yaml
PanelType: "SSpanel"
ApiConfig:
  ApiHost: "https://proxy.sustlzq.cn"
  ApiKey: "sspanel_webapi_key_2026"  # 必须与 SSPanel-Uim 中的 muKey 完全一致
  NodeID: 1  # 节点ID，对应 SSPanel-Uim 中的节点ID
  # ... 其他配置
```

### 3. 关键验证点

1. **ApiKey 匹配**：XrayR 的 `ApiKey` 必须与 SSPanel-Uim 的 `muKey` 完全一致
2. **ApiHost 匹配**：XrayR 的 `ApiHost` 必须与 SSPanel-Uim 的 `webAPIUrl` 完全一致
3. **节点ID存在**：XrayR 配置的 `NodeID` 必须在 SSPanel-Uim 中存在且启用
4. **请求URL格式**：XrayR 请求的 URL 应为 `https://proxy.sustlzq.cn/mod_mu/nodes/1/info?key=sspanel_webapi_key_2026`

### 4. 测试方法

可以使用 `curl` 命令直接测试 API 请求，确认是否能正常返回数据：

```bash
curl "https://proxy.sustlzq.cn/mod_mu/nodes/1/info?key=sspanel_webapi_key_2026"
```

如果返回类似以下内容，则表示配置正确：

```json
{"ret":1,"data":{"node_speedlimit":100,"sort":1,"server":"example.com","custom_config":{},"type":"SSPanel-UIM","version":"2025.1.0"}}
```

### 5. 调试建议

1. 检查 XrayR 日志，确认完整的请求 URL 和错误信息
2. 检查 SSPanel-Uim 日志，查看是否有相关的错误记录
3. 确认节点在 SSPanel-Uim 中已启用（类型不为 0）
4. 确认节点的 IP 地址已添加到 SSPanel-Uim 的节点列表中（如果 `checkNodeIp` 为 true）

## 常见错误示例

1. **ApiKey 错误**：
   ```
   curl "https://proxy.sustlzq.cn/mod_mu/nodes/1/info?key=wrong_key"
   # 返回：{"ret":0,"msg":"Invalid request."}
   ```

2. **缺少 key 参数**：
   ```
   curl "https://proxy.sustlzq.cn/mod_mu/nodes/1/info"
   # 返回：{"ret":0,"msg":"Invalid request."}
   ```

3. **节点不存在**：
   ```
   curl "https://proxy.sustlzq.cn/mod_mu/nodes/999/info?key=sspanel_webapi_key_2026"
   # 返回：{"ret":0,"msg":"Node not found."}
   ```

4. **节点未启用**：
   ```
   curl "https://proxy.sustlzq.cn/mod_mu/nodes/1/info?key=sspanel_webapi_key_2026"
   # 返回：{"ret":0,"msg":"Node is not enabled."}
   ```

## 常见问题补充

### 1. 权限错误导致无法写入 debug.log 文件

如果遇到类似以下错误：
```
Warning: file_put_contents(/home/ubuntu/TraeProjects/sspanel/debug.log): Failed to open stream: Permission denied
```

这是因为代码中存在调试代码尝试写入日志文件，但没有正确的权限。解决方法是删除或注释掉相关调试代码。

### 2. Invalid request IP. 错误

如果遇到 `Invalid request IP.` 错误，这是因为 SSPanel-Uim 启用了 IP 验证功能，但节点的 IP 地址没有在 SSPanel-Uim 的节点列表中找到。

解决方法：
1. 在 SSPanel-Uim 管理后台添加节点的 IP 地址到节点配置中
2. 或暂时关闭 IP 验证功能，将 `/home/ubuntu/TraeProjects/sspanel/config/.config.php` 中的 `checkNodeIp` 设置为 `false`

### 3. 节点认证方式

SSPanel-Uim 支持两种节点认证方式：

#### 3.1 全局 muKey 认证
- XrayR 配置中的 `ApiKey` 对应 SSPanel-Uim 配置文件中的 `muKey`
- `muKey` 是一个固定值，位于 `/home/ubuntu/TraeProjects/sspanel/config/.config.php` 文件中
- 默认值为 `sspanel_webapi_key_2026`（建议修改为更安全的随机字符串）
- 所有节点共享同一个密钥

#### 3.2 节点独立通讯密钥认证（推荐）
- 每个节点可以使用自己的通讯密钥（节点的 `password` 字段）进行认证
- 在 SSPanel-Uim 管理后台为每个节点生成并配置独立的通讯密钥
- 提高安全性：一个节点的密码泄露不会影响其他节点
- 更灵活的配置：可以根据需要选择使用全局 muKey 或节点独立密码

#### 3.3 使用方法

1. 在 SSPanel-Uim 管理后台为每个节点生成并配置独立的通讯密钥（`password` 字段）
2. 在 XrayR 配置中，将 `ApiKey` 设置为对应节点的通讯密钥
3. 重启 XrayR 服务，节点将使用自己的密钥进行认证

#### 3.4 安全建议

1. 确保每个节点的通讯密钥足够复杂（建议至少 32 位随机字符串）
2. 定期更新节点通讯密钥
3. 启用 IP 验证功能（将 `checkNodeIp` 设置为 `true`），进一步提高安全性
4. 定期检查节点的在线状态和日志，及时发现异常情况

### 4. custom_config format error: json: cannot unmarshal ... into Go struct field CustomConfig... of type string

如果遇到类似以下错误：
```
custom_config format error: json: cannot unmarshal number into Go struct field CustomConfig.offset_port_node of type string
```
or
```
custom_config format error: json: cannot unmarshal bool into Go struct field CustomConfig.allow_insecure of type string
```

这是因为 XrayR 期望某些字段是字符串类型，但 SSPanel-Uim 返回的是数字或布尔类型。XrayR 期望为字符串的字段包括：
- `offset_port_user`
- `offset_port_node`
- `allow_insecure`
- `mux`
- `udp`
- `alter_id`
- `enable_vless`
- `enable_xtls`
- `grpc`

解决方法：
1. 已修改 SSPanel-Uim 代码，确保返回的这些字段都是字符串类型
2. 或在 SSPanel-Uim 管理后台配置 custom_config 时，将这些字段的值用引号包裹，例如：
   ```json
   {"offset_port_user":"443","offset_port_node":"7443","network":"tcp","allow_insecure":"false","mux":"true","udp":"true"}
   ```

## 验证更改

完成上述更改后，建议重启 XrayR 服务，然后检查连接情况：

```bash
# 重启 XrayR 服务（具体命令可能因系统而异）
sudo systemctl restart xrayr

# 查看 XrayR 日志
sudo journalctl -u xrayr -f
```

## 总结

XrayR 节点连接失败的主要原因包括：
1. 配置不匹配，特别是 `ApiKey` 和 `ApiHost` 字段
2. IP 验证失败
3. custom_config 格式错误，特别是字段类型不匹配

通过检查配置文件、调整 IP 验证设置和确保字段类型正确，可以解决大多数连接问题。如果遇到其他问题，可以参考本文档的常见问题部分进行排查。