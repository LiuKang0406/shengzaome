<?php

namespace App\Traits;

/**
 * BilingualFields Trait
 * 让 Eloquent Model 自动根据当前 locale 返回中英文字段。
 * 中文 (zh) 返回原字段，英文 (en) 返回 {field}_en 字段（如果存在且非空）。
 * locale 由 SetLocale middleware 注入到 container。
 */
trait BilingualFields
{
    /**
     * 覆盖 Eloquent 的 getAttribute 来切换字段
     */
    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);

        // 从 container 读取当前双语 locale，默认 zh
        $locale = app()->bound('app.locale_bilingual') ? app('app.locale_bilingual') : 'zh';

        // 如果是英文 locale，且原字段有对应的 _en 字段且非空，则返回英文
        if ($locale === 'en') {
            $enKey = $key . '_en';
            // 直接查 attributes 数组，避免递归
            if (array_key_exists($enKey, $this->attributes) 
                && $this->attributes[$enKey] !== '' 
                && $this->attributes[$enKey] !== null) {
                $value = parent::getAttribute($enKey);
            }
        }

        return $value;
    }
}
