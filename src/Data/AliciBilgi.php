<?php

namespace FurkanMeclis\SuratKargo\Data;

class AliciBilgi
{

    /**
     * @var string $KisiKurum
     */
    protected $KisiKurum = null;

    /**
     * @var string $SahisBirim
     */
    protected $SahisBirim = null;

    /**
     * @var string $AliciAdresi
     */
    protected $AliciAdresi = null;

    /**
     * @var string $Il
     */
    protected $Il = null;

    /**
     * @var string $Ilce
     */
    protected $Ilce = null;

    /**
     * @var string $TelefonEv
     */
    protected $TelefonEv = null;

    /**
     * @var string $TelefonIs
     */
    protected $TelefonIs = null;

    /**
     * @var string $TelefonCep
     */
    protected $TelefonCep = null;

    /**
     * @var string $Email
     */
    protected $Email = null;

    /**
     * @var string $AliciKodu
     */
    protected $AliciKodu = null;

    /**
     * @var string $SevkAdresiAdi
     */
    protected $SevkAdresiAdi = null;

    /**
     * @var string $BayiNo
     */
    protected $BayiNo = null;

    /**
     * @var string $EntegrasyonId
     */
    protected $EntegrasyonId = null;

    /**
     * @var string $EntegrasyonHesaplamaTuru
     */
    protected $EntegrasyonHesaplamaTuru = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return string
     */
    public function getKisiKurum()
    {
      return $this->KisiKurum;
    }

    /**
     * @param string $KisiKurum
     * @return \FurkanMeclis\SuratKargo\Data\AliciBilgi
     */
    public function setKisiKurum($KisiKurum)
    {
      $this->KisiKurum = $KisiKurum;
      return $this;
    }

    /**
     * @return string
     */
    public function getSahisBirim()
    {
      return $this->SahisBirim;
    }

    /**
     * @param string $SahisBirim
     * @return \FurkanMeclis\SuratKargo\Data\AliciBilgi
     */
    public function setSahisBirim($SahisBirim)
    {
      $this->SahisBirim = $SahisBirim;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciAdresi()
    {
      return $this->AliciAdresi;
    }

    /**
     * @param string $AliciAdresi
     * @return \FurkanMeclis\SuratKargo\Data\AliciBilgi
     */
    public function setAliciAdresi($AliciAdresi)
    {
      $this->AliciAdresi = $AliciAdresi;
      return $this;
    }

    /**
     * @return string
     */
    public function getIl()
    {
      return $this->Il;
    }

    /**
     * @param string $Il
     * @return \FurkanMeclis\SuratKargo\Data\AliciBilgi
     */
    public function setIl($Il)
    {
      $this->Il = $Il;
      return $this;
    }

    /**
     * @return string
     */
    public function getIlce()
    {
      return $this->Ilce;
    }

    /**
     * @param string $Ilce
     * @return \FurkanMeclis\SuratKargo\Data\AliciBilgi
     */
    public function setIlce($Ilce)
    {
      $this->Ilce = $Ilce;
      return $this;
    }

    /**
     * @return string
     */
    public function getTelefonEv()
    {
      return $this->TelefonEv;
    }

    /**
     * @param string $TelefonEv
     * @return \FurkanMeclis\SuratKargo\Data\AliciBilgi
     */
    public function setTelefonEv($TelefonEv)
    {
      $this->TelefonEv = $TelefonEv;
      return $this;
    }

    /**
     * @return string
     */
    public function getTelefonIs()
    {
      return $this->TelefonIs;
    }

    /**
     * @param string $TelefonIs
     * @return \FurkanMeclis\SuratKargo\Data\AliciBilgi
     */
    public function setTelefonIs($TelefonIs)
    {
      $this->TelefonIs = $TelefonIs;
      return $this;
    }

    /**
     * @return string
     */
    public function getTelefonCep()
    {
      return $this->TelefonCep;
    }

    /**
     * @param string $TelefonCep
     * @return \FurkanMeclis\SuratKargo\Data\AliciBilgi
     */
    public function setTelefonCep($TelefonCep)
    {
      $this->TelefonCep = $TelefonCep;
      return $this;
    }

    /**
     * @return string
     */
    public function getEmail()
    {
      return $this->Email;
    }

    /**
     * @param string $Email
     * @return \FurkanMeclis\SuratKargo\Data\AliciBilgi
     */
    public function setEmail($Email)
    {
      $this->Email = $Email;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciKodu()
    {
      return $this->AliciKodu;
    }

    /**
     * @param string $AliciKodu
     * @return \FurkanMeclis\SuratKargo\Data\AliciBilgi
     */
    public function setAliciKodu($AliciKodu)
    {
      $this->AliciKodu = $AliciKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getSevkAdresiAdi()
    {
      return $this->SevkAdresiAdi;
    }

    /**
     * @param string $SevkAdresiAdi
     * @return \FurkanMeclis\SuratKargo\Data\AliciBilgi
     */
    public function setSevkAdresiAdi($SevkAdresiAdi)
    {
      $this->SevkAdresiAdi = $SevkAdresiAdi;
      return $this;
    }

    /**
     * @return string
     */
    public function getBayiNo()
    {
      return $this->BayiNo;
    }

    /**
     * @param string $BayiNo
     * @return \FurkanMeclis\SuratKargo\Data\AliciBilgi
     */
    public function setBayiNo($BayiNo)
    {
      $this->BayiNo = $BayiNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getEntegrasyonId()
    {
      return $this->EntegrasyonId;
    }

    /**
     * @param string $EntegrasyonId
     * @return \FurkanMeclis\SuratKargo\Data\AliciBilgi
     */
    public function setEntegrasyonId($EntegrasyonId)
    {
      $this->EntegrasyonId = $EntegrasyonId;
      return $this;
    }

    /**
     * @return string
     */
    public function getEntegrasyonHesaplamaTuru()
    {
      return $this->EntegrasyonHesaplamaTuru;
    }

    /**
     * @param string $EntegrasyonHesaplamaTuru
     * @return \FurkanMeclis\SuratKargo\Data\AliciBilgi
     */
    public function setEntegrasyonHesaplamaTuru($EntegrasyonHesaplamaTuru)
    {
      $this->EntegrasyonHesaplamaTuru = $EntegrasyonHesaplamaTuru;
      return $this;
    }

}
