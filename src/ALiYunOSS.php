<?php

namespace RSHDSDK\ALiYunOSS;

use OSS\Core\OssException;
use OSS\OssClient;

class ALiYunOSS
{
    /**
     * @var ALiOSSConfig
     */
    protected $ossConfig;

    /**
     * @var OssClient
     */
    protected $ossInstance;

    public function __construct($config)
    {
        $this->ossConfig = new ALiOSSConfig($config);

        $this->ossInstance = $this->getOSSClient();
    }

    /**
     * @return OssClient
     */
    protected function getOSSClient()
    {
        //单例模式
        if ($this->ossInstance) {
            return $this->ossInstance;
        }

        // isCName 是否使用自定义域名
        return new OSSClient(
            $this->ossConfig->getAccessKeyId(),
            $this->ossConfig->getAccessKeySecret(),
            $this->ossConfig->getEndpoint(),
            $this->ossConfig->isCName());
    }

    /**
     * 判断文件是否存在
     * @param $objectPath
     * @return bool|null
     * @throws OssException
     * @throws \OSS\Http\RequestCore_Exception
     */
    public function objectExist($objectPath)
    {
        return $this->ossInstance->doesObjectExist($this->ossConfig->getBucketName(), $objectPath);
    }

    /**
     * 字符串上传，把一个字符串保存到oss中
     * @param string $objectPath 保存到oss的路径
     * @param string $content 字符串
     * @return array|null
     * @throws \OSS\Core\OssException
     * @throws \OSS\Http\RequestCore_Exception
     */
    public function uploadContent($objectPath, $content)
    {
        return $this->ossInstance->putObject($this->ossConfig->getBucketName(), $objectPath, $content);
    }

    /**
     * 上传本地文件到oss
     * @param string $localPath
     * @param string $objectPath
     * @return array|null
     * @throws \OSS\Core\OssException
     * @throws \OSS\Http\RequestCore_Exception
     */
    public function uploadFile($localPath, $objectPath)
    {

        return $this->ossInstance->uploadFile($this->ossConfig->getBucketName(), $objectPath, $localPath);
    }

    /**
     * 获取object文件内容
     * @param string $objectPath 对象在oss中的完整路径
     * @param array $options
     * @return string|null
     * @throws \OSS\Core\OssException
     * @throws \OSS\Http\RequestCore_Exception
     */
    public function getObjectContent($objectPath, $options = null)
    {
        return $this->ossInstance->getObject($this->ossConfig->getBucketName(), $objectPath, $options);
    }

    /**
     * 保存oss对象到本地
     * @param string $objectPath
     * @param string $localPath 本地保存的完整路径，包括文件名
     * @return string|null
     * @throws \OSS\Core\OssException
     * @throws \OSS\Http\RequestCore_Exception
     */
    public function downloadFile($objectPath, $localPath)
    {
        return $this->ossInstance->getObject($this->ossConfig->getBucketName(), $objectPath, [OssClient::OSS_FILE_DOWNLOAD => $localPath]);
    }

    /**
     * @param string $objectPath
     * @param string $method
     * @param array|null $options
     * @return string
     * @throws \OSS\Core\OssException
     */
    public function getObjectSignUrl($objectPath, $method = 'GET', $options = null)
    {
        if (empty($options)) {
            $options = ["response-content-disposition"=>"inline"];
        }

        return $this->ossInstance->signUrl($this->ossConfig->getBucketName(),
            $objectPath,
            $this->ossConfig->getSignTimeout(),
            $method,
            $options);
    }

    /**
     * fixed：固定宽高，强制缩放。
     * @param string $objectPath
     * @param int $width
     * @param int $height
     * @return string
     * @throws OssException
     */
    public function getPicSignUrlFixedMode($objectPath, $width, $height)
    {
        return $this->getPicSignUrl($objectPath, 'fixed', $width, $height);
    }

    /**
     * lfit 等比缩放，缩放图限制为指定w与h的矩形内的最大图片。
     * @param string $objectPath
     * @param int $width
     * @param int $height
     * @return string
     * @throws OssException
     */
    public function getPicSignUrlLfitMode($objectPath, $width, $height)
    {
        return $this->getPicSignUrl($objectPath, 'lfit', $width, $height);
    }

    /**
     * @param string $objectPath
     * @param string $mode
     * @param int $width
     * @param int $height
     * @return string
     * @throws OssException
     */
    public function getPicSignUrl($objectPath, $mode, $width, $height)
    {
        $resize = "image/resize,m_{$mode},h_{$height},w_{$width}";

        return $this->ossInstance->signUrl($this->ossConfig->getBucketName(),
            $objectPath,
            $this->ossConfig->getSignTimeout(),
            'GET',["response-content-disposition"=>"inline", OssClient::OSS_PROCESS => $resize]);
    }

    /**
     * 获取授权访问的url，比如获取视频文件路径，播放视频
     * @param string $objectPath
     * @param string $method
     * @param array|null $options
     * @return string
     * @throws OssException
     */
    public function getSignUrl($objectPath, $method = 'GET', $options = null)
    {
        return $this->ossInstance->signUrl($this->ossConfig->getBucketName(),
            $objectPath,
            $this->ossConfig->getSignTimeout(),
            $method,
            $options);
    }

    /**
     * 静态实例方法
     * @param $config
     * @return self
     */
    public static function instance($config)
    {
        return new self($config);
    }
}