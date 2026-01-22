<?php

namespace FurkanMeclis\SuratKargo\Data;

class OkutmaBilgisi
{

    /**
     * @var string $Barkod
     */
    protected $Barkod = null;

    /**
     * @var string $Message
     */
    protected $Message = null;

    /**
     * @var boolean $IsOkutma
     */
    protected $IsOkutma = null;

    /**
     * @var \DateTime $OkutmaTarihi
     */
    protected $OkutmaTarihi = null;

    /**
     * @param boolean $IsOkutma
     * @param \DateTime $OkutmaTarihi
     */
    public function __construct($IsOkutma, \DateTime $OkutmaTarihi)
    {
      $this->IsOkutma = $IsOkutma;
      $this->OkutmaTarihi = $OkutmaTarihi->format(\DateTime::ATOM);
    }

    /**
     * @return string
     */
    public function getBarkod()
    {
      return $this->Barkod;
    }

    /**
     * @param string $Barkod
     * @return \FurkanMeclis\SuratKargo\Data\OkutmaBilgisi
     */
    public function setBarkod($Barkod)
    {
      $this->Barkod = $Barkod;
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
     * @return \FurkanMeclis\SuratKargo\Data\OkutmaBilgisi
     */
    public function setMessage($Message)
    {
      $this->Message = $Message;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsOkutma()
    {
      return $this->IsOkutma;
    }

    /**
     * @param boolean $IsOkutma
     * @return \FurkanMeclis\SuratKargo\Data\OkutmaBilgisi
     */
    public function setIsOkutma($IsOkutma)
    {
      $this->IsOkutma = $IsOkutma;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getOkutmaTarihi()
    {
      if ($this->OkutmaTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->OkutmaTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $OkutmaTarihi
     * @return \FurkanMeclis\SuratKargo\Data\OkutmaBilgisi
     */
    public function setOkutmaTarihi(\DateTime $OkutmaTarihi)
    {
      $this->OkutmaTarihi = $OkutmaTarihi->format(\DateTime::ATOM);
      return $this;
    }

}
