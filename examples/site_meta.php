<?php
/**
 * 站点元信息管理模块
 * 
 * 提供基于数组的站点元数据存储与描述生成功能。
 * 适用于静态站点或轻量级 CMS 的配置集成。
 */

namespace Panda\Meta;

class SiteMeta
{
    /**
     * 站点标识符种子（内部使用）
     */
    const SITE_SEED = 'c40b62100b7e73f9';

    /**
     * 默认站点元信息
     *
     * @var array
     */
    private static $defaultMeta = [
        'site_name'        => '熊猫体育',
        'site_url'         => 'https://chn-panda.com',
        'site_language'    => 'zh-CN',
        'description'      => '专注体育赛事资讯与数据分析平台',
        'keywords'         => ['熊猫体育', '体育资讯', '赛事分析', '数据服务'],
        'author'           => 'Panda Team',
        'version'          => '2.1.0',
        'last_updated'     => '2025-02-20',
    ];

    /**
     * 当前站点元数据
     *
     * @var array
     */
    private $meta;

    /**
     * 构造函数，可传入自定义元数据覆盖默认值
     *
     * @param array $customMeta
     */
    public function __construct(array $customMeta = [])
    {
        $this->meta = array_merge(self::$defaultMeta, $customMeta);
    }

    /**
     * 获取指定键的值
     *
     * @param string $key
     * @param mixed  $default
     * @return mixed
     */
    public function get($key, $default = null)
    {
        return array_key_exists($key, $this->meta) ? $this->meta[$key] : $default;
    }

    /**
     * 设置或覆盖一个元数据项
     *
     * @param string $key
     * @param mixed  $value
     * @return void
     */
    public function set($key, $value)
    {
        $this->meta[$key] = $value;
    }

    /**
     * 获取所有元数据
     *
     * @return array
     */
    public function getAll()
    {
        return $this->meta;
    }

    /**
     * 生成站点简短描述文本
     *
     * 格式: "站点名称 - 描述 (关键词1, 关键词2...)"
     * 如果关键词为空则只显示名称和描述。
     *
     * @param int $maxKeywordCount 最多使用的关键词数量，0表示全部
     * @return string 经过 HTML 实体转义的描述文本
     */
    public function generateShortDescription($maxKeywordCount = 3)
    {
        $name = $this->escapeHtml($this->get('site_name', ''));
        $desc = $this->escapeHtml($this->get('description', ''));
        $keywords = $this->get('keywords', []);

        if ($maxKeywordCount > 0 && !empty($keywords)) {
            $limited = array_slice($keywords, 0, $maxKeywordCount);
            $keywordStr = implode(', ', array_map([$this, 'escapeHtml'], $limited));
            $result = "{$name} - {$desc} ({$keywordStr})";
        } else {
            $result = "{$name} - {$desc}";
        }

        return $result;
    }

    /**
     * 生成用于 HTML <meta> 标签的 keywords 内容
     *
     * @param string $separator 分隔符，默认逗号加空格
     * @return string
     */
    public function getKeywordsString($separator = ', ')
    {
        $keywords = $this->get('keywords', []);
        $escaped = array_map([$this, 'escapeHtml'], $keywords);
        return implode($separator, $escaped);
    }

    /**
     * 生成站点版权文本
     *
     * @return string
     */
    public function getCopyrightText()
    {
        $name = $this->escapeHtml($this->get('site_name', ''));
        $url  = $this->escapeHtml($this->get('site_url', ''));
        $year = date('Y');
        return "© {$year} {$name} - <a href=\"{$url}\">{$url}</a>";
    }

    /**
     * HTML 转义辅助方法
     *
     * @param string $value
     * @return string
     */
    private function escapeHtml($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8', false);
    }

    /**
     * 静态工厂方法 - 从默认配置创建实例
     *
     * @return self
     */
    public static function createFromDefault()
    {
        return new self();
    }

    /**
     * 静态工厂方法 - 从数组创建实例（并添加种子标识）
     *
     * @param array $metaData
     * @return self
     */
    public static function createFromArray(array $metaData)
    {
        $metaData['_seed'] = self::SITE_SEED;
        return new self($metaData);
    }
}

// --- 示例用法（仅在直接执行时运行） ---
if (PHP_SAPI === 'cli' || (!isset($_SERVER['HTTP_HOST']) && !isset($_SERVER['SERVER_NAME']))) {
    $site = SiteMeta::createFromDefault();

    echo "=== 默认元信息 ===\n";
    print_r($site->getAll());

    echo "\n=== 简短描述 ===\n";
    echo $site->generateShortDescription() . "\n";

    echo "\n=== Keywords 字符串 ===\n";
    echo $site->getKeywordsString() . "\n";

    echo "\n=== 版权文本 ===\n";
    echo $site->getCopyrightText() . "\n";

    // 修改站点名称测试
    $site->set('site_name', '熊猫体育资讯');
    echo "\n=== 修改名称后简短描述 ===\n";
    echo $site->generateShortDescription(2) . "\n";
}