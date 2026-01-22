<?php

namespace FurkanMeclis\SuratKargo\Data;

class SiparisBilgisi
{

    /**
     * @var string $SiparisKodu
     */
    protected $SiparisKodu = null;

    /**
     * @var ArrayOfOkutmaBilgisi $Barkodlar
     */
    protected $Barkodlar = null;

    /**
     * @var string $Message
     */
    protected $Message = null;

    
    public function __construct()
    {
    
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
     * @return \FurkanMeclis\SuratKargo\Data\SiparisBilgisi
     */
    public function setSiparisKodu($SiparisKodu)
    {
      $this->SiparisKodu = $SiparisKodu;
      return $this;
    }

    /**
     * @return ArrayOfOkutmaBilgisi
     */
    public function getBarkodlar()
    {
      return $this->Barkodlar;
    }

    /**
     * @param ArrayOfOkutmaBilgisi $Barkodlar
     * @return \FurkanMeclis\SuratKargo\Data\SiparisBilgisi
     */
    public function setBarkodlar($Barkodlar)
    {
      $this->Barkodlar = $Barkodlar;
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
     * @return \FurkanMeclis\SuratKargo\Data\SiparisBilgisi
     */
    public function setMessage($Message)
    {
      $this->Message = $Message;
      return $this;
    }

}
