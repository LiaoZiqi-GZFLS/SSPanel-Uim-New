<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\AuthController;
use App\Controllers\BaseController;
use App\Models\Config;
use App\Models\User;
use App\Models\UserMoneyLog;
use App\Services\I18n;
use App\Utils\Hash;
use App\Utils\Tools;
use Exception;
use Psr\Http\Message\ResponseInterface;
use Slim\Http\Response;
use Slim\Http\ServerRequest;

final class UserController extends BaseController
{
    private static array $details = [
        'field' => [
            'op' => '操作',
            'id' => '用户ID',
            'user_name' => '昵称',
            'email' => '邮箱',
            'money' => '余额',
            'ref_by' => '邀请人',
            'transfer_enable' => '流量限制',
            'transfer_used' => '当期用量',
            'class' => '等级',
            'is_admin' => '是否管理员',
            'is_banned' => '是否封禁',
            'is_inactive' => '是否闲置',
            'reg_date' => '注册时间',
            'class_expire' => '等级过期',
        ],
        'create_dialog' => [
            [
                'id' => 'email',
                'info' => '登录邮箱',
                'type' => 'input',
                'placeholder' => '',
            ],
            [
                'id' => 'password',
                'info' => '登录密码',
                'type' => 'input',
                'placeholder' => '留空则随机生成',
            ],
            [
                'id' => 'ref_by',
                'info' => '邀请人',
                'type' => 'input',
                'placeholder' => '邀请人的用户id，可留空',
            ],
            [
                'id' => 'balance',
                'info' => '账户余额',
                'type' => 'input',
                'placeholder' => '-1为按默认设置，其他为指定值',
            ],
        ],
    ];

    private static array $update_field = [
        'email',
        'user_name',
        'pass',
        'money',
        'ref_by',
        'port',
        'method',
        'transfer_enable',
        'node_group',
        'class',
        'class_expire',
        'auto_reset_day',
        'auto_reset_bandwidth',
        'node_speedlimit',
        'node_iplimit',
        'locale',
        'banned_reason',
        'remark',
    ];

    /**
     * @throws Exception
     */
    public function index(ServerRequest $request, Response $response, array $args): ResponseInterface
    {
        return $response->write(
            $this->view()
                ->assign('details', self::$details)
                ->fetch('admin/user/index.tpl')
        );
    }

    /**
     * @throws Exception
     */
    public function create(ServerRequest $request, Response $response, array $args): ResponseInterface
    {
        $email = $request->getParam('email');
        $ref_by = $request->getParam('ref_by');
        $password = $request->getParam('password');
        $balance = $request->getParam('balance');

        if ($email === '') {
            return $response->withJson([
                'ret' => 0,
                'msg' => '邮箱不能为空',
            ]);
        }

        $exist = (new User())->where('email', $email)->first();

        if ($exist !== null) {
            return $response->withJson([
                'ret' => 0,
                'msg' => '邮箱已存在',
            ]);
        }

        if ($password === '') {
            $password = Tools::genRandomChar(16);
        }

        (new AuthController())->registerHelper(
            $response,
            'user',
            $email,
            $password,
            '',
            0,
            '',
            $balance,
            1
        );
        $user = (new User())->where('email', $email)->first();

        if ($ref_by !== '') {
            $user->ref_by = (int) $ref_by;
            $user->save();
        }

        return $response->withJson([
            'ret' => 1,
            'msg' => '添加成功，用户邮箱：' . $email . ' 密码：'.$password,
        ]);
    }

    /**
     * @throws Exception
     */
    public function edit(ServerRequest $request, Response $response, array $args): ResponseInterface
    {
        $user = (new User())->find($args['id']);
        $user->last_use_time = Tools::toDateTime($user->last_use_time);
        $user->last_check_in_time = Tools::toDateTime($user->last_check_in_time);
        $user->last_login_time = Tools::toDateTime($user->last_login_time);

        return $response->write(
            $this->view()
                ->assign('update_field', self::$update_field)
                ->assign('edit_user', $user)
                ->assign('ss_methods', Tools::getSsMethod())
                ->assign('locales', I18n::getLocaleList())
                ->fetch('admin/user/edit.tpl')
        );
    }

    public function update(ServerRequest $request, Response $response, array $args): ResponseInterface
    {
        try {
            $id = (int) $args['id'];
            $user = (new User())->find($id);

            if ($user === null) {
                return $response->withJson([
                    'ret' => 0,
                    'msg' => '用户不存在',
                ]);
            }

        if ($request->getParam('pass') !== '' && $request->getParam('pass') !== null) {
            $user->pass = Hash::passwordHash($request->getParam('pass'));

            if (Config::obtain('enable_forced_replacement')) {
                $user->removeLink();
            }
        }

        if ($request->getParam('money') !== '' &&
            $request->getParam('money') !== null &&
            (float) $request->getParam('money') !== $user->money
        ) {
            $money = (float) $request->getParam('money');
            $diff = $money - $user->money;
            $remark = ($diff > 0 ? '管理员添加余额' : '管理员扣除余额');
            (new UserMoneyLog())->add($id, (float) $user->money, $money, $diff, $remark);
            $user->money = $money;
        }

        // Handle email - only update if not empty
        $email = $request->getParam('email');
        if ($email !== null && $email !== '') {
            $user->email = $email;
        }
        
        // Handle user_name - only update if not empty
        $userName = $request->getParam('user_name');
        if ($userName !== null && $userName !== '') {
            $user->user_name = $userName;
        }
        
        // Handle ref_by - integer field
        $refBy = $request->getParam('ref_by');
        if ($refBy !== null && $refBy !== '') {
            $user->ref_by = (int) $refBy;
        }
        
        // Handle port - integer field
        $port = $request->getParam('port');
        if ($port !== null && $port !== '') {
            $user->port = (int) $port;
        }
        
        // Handle method - always save even if empty
        $method = $request->getParam('method');
        if ($method !== null) {
            $user->method = $method;
        }
        
        // Handle transfer_enable with validation
        $transferEnableStr = $request->getParam('transfer_enable');
        if ($transferEnableStr !== null && $transferEnableStr !== '') {
            $transferEnable = Tools::autoBytesR($transferEnableStr);
            if ($transferEnable !== -1) {
                $user->transfer_enable = $transferEnable;
            }
        }
        
        // Handle node_group - integer field
        $nodeGroup = $request->getParam('node_group');
        if ($nodeGroup !== null && $nodeGroup !== '') {
            $user->node_group = (int) $nodeGroup;
        }
        
        // Handle class - integer field
        $class = $request->getParam('class');
        if ($class !== null && $class !== '') {
            $user->class = (int) $class;
        }
        
        // Handle class_expire - always save even if empty
        $classExpire = $request->getParam('class_expire');
        if ($classExpire !== null) {
            $user->class_expire = $classExpire;
        }
        
        // Handle auto_reset_day - integer field
        $autoResetDay = $request->getParam('auto_reset_day');
        if ($autoResetDay !== null && $autoResetDay !== '') {
            $user->auto_reset_day = (int) $autoResetDay;
        }
        
        // Handle auto_reset_bandwidth - float field
        $autoResetBandwidth = $request->getParam('auto_reset_bandwidth');
        if ($autoResetBandwidth !== null && $autoResetBandwidth !== '') {
            $user->auto_reset_bandwidth = (float) $autoResetBandwidth;
        }
        
        // Handle node_speedlimit - integer field
        $nodeSpeedlimit = $request->getParam('node_speedlimit');
        if ($nodeSpeedlimit !== null && $nodeSpeedlimit !== '') {
            $user->node_speedlimit = (int) $nodeSpeedlimit;
        }
        
        // Handle node_iplimit - integer field
        $nodeIplimit = $request->getParam('node_iplimit');
        if ($nodeIplimit !== null && $nodeIplimit !== '') {
            $user->node_iplimit = (int) $nodeIplimit;
        }
        
        // Handle locale - only update if not empty
        $locale = $request->getParam('locale');
        if ($locale !== null && $locale !== '') {
            $user->locale = $locale;
        }
        
        // Handle boolean fields
        $user->is_admin = $request->getParam('is_admin') === '1' || $request->getParam('is_admin') === true ? 1 : 0;
        $user->is_shadow_banned = $request->getParam('is_shadow_banned') === '1' || $request->getParam('is_shadow_banned') === true ? 1 : 0;
        $user->is_banned = $request->getParam('is_banned') === '1' || $request->getParam('is_banned') === true ? 1 : 0;
        
        // Handle banned_reason - always save even if empty
        $bannedReason = $request->getParam('banned_reason');
        $user->banned_reason = $bannedReason !== null ? $bannedReason : '';
        
        // Handle remark - always save even if empty
        $remark = $request->getParam('remark');
        $user->remark = $remark !== null ? $remark : '';

        if (! $user->save()) {
            return $response->withJson([
                'ret' => 0,
                'msg' => '修改失败',
            ]);
        }

        return $response->withJson([
            'ret' => 1,
            'msg' => '修改成功',
        ]);
        } catch (Exception $e) {
            // Log the error for debugging
            error_log('User update error: ' . $e->getMessage());
            error_log('Trace: ' . $e->getTraceAsString());
            
            // Return detailed error in debug mode
            if ($_ENV['debug']) {
                return $response->withJson([
                    'ret' => 0,
                    'msg' => '修改失败: ' . $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
            }
            
            return $response->withJson([
                'ret' => 0,
                'msg' => '修改失败',
            ]);
        }
    }

    public function delete(ServerRequest $request, Response $response, array $args): ResponseInterface
    {
        $id = $args['id'];
        $user = (new User())->find((int) $id);

        if (! $user->kill()) {
            return $response->withJson([
                'ret' => 0,
                'msg' => '删除失败',
            ]);
        }

        return $response->withJson([
            'ret' => 1,
            'msg' => '删除成功',
        ]);
    }

    public function ajax(ServerRequest $request, Response $response, array $args): ResponseInterface
    {
        $users = (new User())->orderBy('id', 'desc')->get();

        foreach ($users as $user) {
            $user->op = '<button class="btn btn-red" id="delete-user-' . $user->id . '" 
            onclick="deleteUser(' . $user->id . ')">删除</button>
            <a class="btn btn-primary" href="/admin/user/' . $user->id . '/edit">编辑</a>';
            $user->transfer_enable = $user->enableTraffic();
            $user->transfer_used = $user->usedTraffic();
            $user->is_admin = $user->is_admin === 1 ? '是' : '否';
            $user->is_banned = $user->is_banned === 1 ? '是' : '否';
            $user->is_inactive = $user->is_inactive === 1 ? '是' : '否';
        }

        return $response->withJson([
            'users' => $users,
        ]);
    }
}
