<?php
class Crypt
{
  protected $key;
  private $data;
  protected $method;

    public function __construct($data)
    {
        $this->key='b6f9ba9652ecb7da77bde77f1f3ca53b';
        $this->method='AES-128-ECB';
        $this->data=$data;
    }


    public function encrypt()
    {
        return bin2hex(openssl_encrypt($this->getData(), $this->method, $this->key));
    }
    public function decrypt()
    {
        return (openssl_decrypt(hex2bin($this->getData()), $this->method, $this->key));
    }
    /**
     * @return mixed
     */
    public function getData()
    {
        return $this->data;
    }

    /**
     * @param mixed $data
     */
    public function setData($data)
    {
        $this->data = $data;
    }


}
?>