<?php

namespace FurkanMeclis\SuratKargo\Data;

class IslemSonucu
{

    /**
     * @var string $SiparisKodu
     */
    protected $SiparisKodu = null;

    /**
     * @var boolean $IsSuccess
     */
    protected $IsSuccess = null;

    /**
     * @var string $Message
     */
    protected $Message = null;

    /**
     * @param boolean $IsSuccess
     */
    public function __construct($IsSuccess)
    {
      $this->IsSuccess = $IsSuccess;
    }

    /**
     * @return string
     */
    public function getSiparisKodu()
    {
      return $this->SiparisKodu;
    }

    /**
     * @param string $SiparisKodu
     * @return \FurkanMeclis\SuratKargo\Data\IslemSonucu
     */
    public function setSiparisKodu($SiparisKodu)
    {
      $this->SiparisKodu = $SiparisKodu;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsSuccess()
    {
      return $this->IsSuccess;
    }

    /**
     * @param boolean $IsSuccess
     * @return \FurkanMeclis\SuratKargo\Data\IslemSonucu
     */
    public function setIsSuccess($IsSuccess)
    {
      $this->IsSuccess = $IsSuccess;
      return $this;
    }

    /**
     * @return string
     */
    public function getMessage()
    {
      return $this->Message;
    }

    /**
     * @param string $Message
     * @return \FurkanMeclis\SuratKargo\Data\IslemSonucu
     */
    public function setMessage($Message)
    {
      $this->Message = $Message;
      return $this;
    }

}
