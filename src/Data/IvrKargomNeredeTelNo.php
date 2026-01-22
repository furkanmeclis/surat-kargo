<?php

namespace FurkanMeclis\SuratKargo\Data;

class IvrKargomNeredeTelNo
{

    /**
     * @var string $Key
     */
    protected $Key = null;

    /**
     * @var string $TelNo
     */
    protected $TelNo = null;

    /**
     * @param string $Key
     * @param string $TelNo
     */
    public function __construct($Key, $TelNo)
    {
      $this->Key = $Key;
      $this->TelNo = $TelNo;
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
     * @return \FurkanMeclis\SuratKargo\Data\IvrKargomNeredeTelNo
     */
    public function setKey($Key)
    {
      $this->Key = $Key;
      return $this;
    }

    /**
     * @return string
     */
    public function getTelNo()
    {
      return $this->TelNo;
    }

    /**
     * @param string $TelNo
     * @return \FurkanMeclis\SuratKargo\Data\IvrKargomNeredeTelNo
     */
    public function setTelNo($TelNo)
    {
      $this->TelNo = $TelNo;
      return $this;
    }

}
