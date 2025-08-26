<?php

namespace RSHDSDK\ALiYunOSS;

use InvalidArgumentException;

class ALiOSSConfig
{
    /**
     * @var array
     */
    protected $config;

    public function __construct($config)
    {
        if (empty($config)) {
            throw new InvalidArgumentException('配置参数不能为空');
        }

        $access_key_id = $config['access_key_id'] ?? '';
        $access_key_secret = $config['access_key_secret'] ?? '';
        $bucket_name = $config['bucket_name'] ?? '';
        $endpoint = $config['endpoint'] ?? '';

        if (empty($access_key_id)) {
            throw new InvalidArgumentException('秘钥 access_key_id 不能为空');
        }

        if (empty($access_key_secret)) {
            throw new InvalidArgumentException('秘钥密码 access_key_secret 不能为空');
        }

        if (empty($bucket_name)) {
            throw new InvalidArgumentException('桶名称 bucket_name 不能为空');
        }

        if (empty($endpoint)) {
            throw new InvalidArgumentException('服务接入点 endpoint 不能为空');
        }

        $this->config = $config;

        $this->config['endpoint'] = strtolower($config['endpoint']);//转换为小写
    }

    public function getAccessKeyId()
    {
        return $this->config['access_key_id'] ?? '';
    }

    public function getAccessKeySecret()
    {
        return $this->config['access_key_secret'] ?? '';
    }

    public function getBucketName()
    {
        return $this->config['bucket_name'] ?? '';
    }

    public function getEndpoint()
    {
        return $this->config['endpoint'] ?? '';
    }

    /**
     * 判断是否使用的是自定义域名 true 是 false 否
     *
     * 参考
     * https://help.aliyun.com/zh/oss/regions-and-endpoints?spm=a2c4g.11186623.help-menu-31815.d_4_1.284f1a83aQpfQp
     * @return bool
     */
    public function isCName()
    {
        //阿里 内网域名
        $suffix = "-internal.aliyuncs.com";
        //阿里 外网域名
        $suffix2 = ".aliyuncs.com";

        if (substr($this->config['endpoint'], -strlen($suffix)) === $suffix) {
            return false;
        } elseif (substr($this->config['endpoint'], -strlen($suffix2)) === $suffix2) {
            return false;
        }

        return true;
    }

    public function getSignTimeout()
    {
        return $this->config['sign_timeout'] ?? 3600;
    }
}