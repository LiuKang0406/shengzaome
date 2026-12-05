<?php

namespace App\Http\Controllers\Admin\System;

use App\Http\Controllers\Admin\Common\CommonController;
use App\Models\KeywordLink;
use Illuminate\Http\Request;

/**
 * 关键词 → 内链 映射的后台管理。
 *
 * 对应表：cms_keyword_links
 * 功能：增删改查 + 批量删除 + 状态切换
 */
class KeywordLinkController extends CommonController
{
    public function index(Request $request)
    {
        $key = $request->input('key', false);
        $state = $request->input('state', false);

        $list = KeywordLink::query()
            ->when($key, function ($q) use ($key) {
                $q->where('keyword', 'like', '%' . $key . '%');
            })
            ->when($state !== false && $state !== '', function ($q) use ($state) {
                $q->where('state', $state);
            })
            ->orderByDesc('sort')
            ->orderByDesc('id')
            ->paginate(15);

        return view('Admin/System/Keywords/keyword_links', [
            'list'  => $list,
            'key'   => $key,
            'state' => $state,
        ]);
    }

    public function create(Request $request)
    {
        $data = $request->input();
        if (empty($data['keyword']) || empty($data['url'])) {
            return ['state' => '0', 'info' => '关键词和链接不能为空'];
        }
        $data['keyword'] = trim($data['keyword']);
        $data['url']     = trim($data['url']);
        $data['target']  = $data['target'] ?? '_blank';
        $data['sort']    = (int) ($data['sort'] ?? 0);
        $data['max_replace'] = (int) ($data['max_replace'] ?? 1);
        $data['state']   = (int) ($data['state'] ?? 1);

        // 防止重复关键词
        $exists = KeywordLink::where('keyword', $data['keyword'])->first();
        if ($exists) {
            return ['state' => '0', 'info' => '该关键词已存在（id=' . $exists->id . '）'];
        }

        $res = KeywordLink::create($data);
        if ($res) {
            KeywordLink::flushCache();
            parent::addLog("创建内链关键词：{$data['keyword']} → {$data['url']}");
            return ['state' => '2', 'info' => '创建成功', 'url' => route('keyword_links.index')];
        }
        return ['state' => '0', 'info' => '创建失败'];
    }

    public function update(Request $request)
    {
        $data = $request->input();
        $id   = (int) ($data['id'] ?? 0);
        if ($id <= 0) {
            return ['state' => '0', 'info' => '参数错误'];
        }
        unset($data['id']);

        $data['keyword']     = trim($data['keyword'] ?? '');
        $data['url']         = trim($data['url'] ?? '');
        $data['target']      = $data['target'] ?? '_blank';
        $data['sort']        = (int) ($data['sort'] ?? 0);
        $data['max_replace'] = (int) ($data['max_replace'] ?? 1);
        $data['state']       = (int) ($data['state'] ?? 1);

        // 同关键词查重（排除自己）
        $dup = KeywordLink::where('keyword', $data['keyword'])->where('id', '!=', $id)->first();
        if ($dup) {
            return ['state' => '0', 'info' => '该关键词已存在（id=' . $dup->id . '）'];
        }

        $res = KeywordLink::where('id', $id)->update($data);
        if ($res !== false) {
            KeywordLink::flushCache();
            parent::addLog("更新内链关键词 #{$id}");
            return ['state' => '1', 'info' => '更新成功'];
        }
        return ['state' => '0', 'info' => '更新失败'];
    }

    public function delete(Request $request)
    {
        $ids = $request->input('id', []);
        if (empty($ids)) {
            return ['state' => '0', 'info' => '请选择要删除的项'];
        }
        $res = KeywordLink::whereIn('id', $ids)->delete();
        if ($res) {
            KeywordLink::flushCache();
            parent::addLog("批量删除内链关键词 " . count($ids) . " 条");
            return ['state' => '1', 'info' => '删除成功'];
        }
        return ['state' => '0', 'info' => '删除失败'];
    }

    public function deleteOne(Request $request)
    {
        $id = (int) $request->input('id', 0);
        if ($id <= 0) {
            return ['state' => '0', 'info' => '参数错误'];
        }
        $res = KeywordLink::where('id', $id)->delete();
        if ($res) {
            KeywordLink::flushCache();
            parent::addLog("删除内链关键词 #{$id}");
            return ['state' => '2', 'info' => '删除成功', 'url' => route('keyword_links.index')];
        }
        return ['state' => '0', 'info' => '删除失败'];
    }

    public function updateState(Request $request)
    {
        $id    = (int) $request->input('id', 0);
        $state = (int) $request->input('state', 0);
        if ($id <= 0) {
            return ['state' => '0', 'info' => '参数错误'];
        }
        $res = KeywordLink::where('id', $id)->update(['state' => $state ? 1 : 0]);
        if ($res !== false) {
            KeywordLink::flushCache();
            return ['state' => '1', 'info' => '操作成功'];
        }
        return ['state' => '0', 'info' => '操作失败'];
    }

    /**
     * 清空关键词缓存（手动触发，部署/调试后可用）
     */
    public function flush()
    {
        KeywordLink::flushCache();
        return ['state' => '1', 'info' => '缓存已清空'];
    }
}
