<?php

namespace FurkanMeclis\SuratKargo\Data;

class IvrKargomNerede
{

    /**
     * @var string $Key
     */
    protected $Key = null;

    /**
     * @var string $TakipNo
     */
    protected $TakipNo = null;

    /**
     * @param string $Key
     * @param string $TakipNo
     */
    public function __construct($Key, $TakipNo)
    {
      $this->Key = $Key;
      $this->TakipNo = $TakipNo;
    }

    /**
     * @return string
     */
    public function getKey()
    {
      return $this->Key;
    }

    /**
     * @param string $Key
     * @return \FurkanMeclis\SuratKargo\Data\IvrKargomNerede
     */
    public function setKey($Key)
    {
      $this->Key = $Key;
      return $this;
    }

    /**
     * @return string
     */
    public function getTakipNo()
    {
      return $this->TakipNo;
    }

    /**
     * @param string $TakipNo
     * @return \FurkanMeclis\SuratKargo\Data\IvrKargomNerede
     */
    public function setTakipNo($TakipNo)
    {
      $this->TakipNo = $TakipNo;
      return $this;
    }

}
