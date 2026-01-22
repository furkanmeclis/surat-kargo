<?php

namespace FurkanMeclis\SuratKargo\Data;

class EIhracatOdemeBilgisi extends SerendipEntity
{

    /**
     * @var string $Kodu
     */
    protected $Kodu = null;

    /**
     * @var string $Adi
     */
    protected $Adi = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var boolean $Varsayilan
     */
    protected $Varsayilan = null;

    /**
     * @var EIhracatOdemeSekli $EIhracatOdemeSekli
     */
    protected $EIhracatOdemeSekli = null;

    /**
     * @var string $IBAN
     */
    protected $IBAN = null;

    /**
     * @var string $HesapNo
     */
    protected $HesapNo = null;

    /**
     * @var string $SwiftKodu
     */
    protected $SwiftKodu = null;

    /**
     * @var string $SubeAdi
     */
    protected $SubeAdi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param boolean $Varsayilan
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Varsayilan)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Varsayilan = $Varsayilan;
    }

    /**
     * @return string
     */
    public function getKodu()
    {
      return $this->Kodu;
    }

    /**
     * @param string $Kodu
     * @return \FurkanMeclis\SuratKargo\Data\EIhracatOdemeBilgisi
     */
    public function setKodu($Kodu)
    {
      $this->Kodu = $Kodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getAdi()
    {
      return $this->Adi;
    }

    /**
     * @param string $Adi
     * @return \FurkanMeclis\SuratKargo\Data\EIhracatOdemeBilgisi
     */
    public function setAdi($Adi)
    {
      $this->Adi = $Adi;
      return $this;
    }

    /**
     * @return string
     */
    public function getAciklama()
    {
      return $this->Aciklama;
    }

    /**
     * @param string $Aciklama
     * @return \FurkanMeclis\SuratKargo\Data\EIhracatOdemeBilgisi
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getVarsayilan()
    {
      return $this->Varsayilan;
    }

    /**
     * @param boolean $Varsayilan
     * @return \FurkanMeclis\SuratKargo\Data\EIhracatOdemeBilgisi
     */
    public function setVarsayilan($Varsayilan)
    {
      $this->Varsayilan = $Varsayilan;
      return $this;
    }

    /**
     * @return EIhracatOdemeSekli
     */
    public function getEIhracatOdemeSekli()
    {
      return $this->EIhracatOdemeSekli;
    }

    /**
     * @param EIhracatOdemeSekli $EIhracatOdemeSekli
     * @return \FurkanMeclis\SuratKargo\Data\EIhracatOdemeBilgisi
     */
    public function setEIhracatOdemeSekli($EIhracatOdemeSekli)
    {
      $this->EIhracatOdemeSekli = $EIhracatOdemeSekli;
      return $this;
    }

    /**
     * @return string
     */
    public function getIBAN()
    {
      return $this->IBAN;
    }

    /**
     * @param string $IBAN
     * @return \FurkanMeclis\SuratKargo\Data\EIhracatOdemeBilgisi
     */
    public function setIBAN($IBAN)
    {
      $this->IBAN = $IBAN;
      return $this;
    }

    /**
     * @return string
     */
    public function getHesapNo()
    {
      return $this->HesapNo;
    }

    /**
     * @param string $HesapNo
     * @return \FurkanMeclis\SuratKargo\Data\EIhracatOdemeBilgisi
     */
    public function setHesapNo($HesapNo)
    {
      $this->HesapNo = $HesapNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getSwiftKodu()
    {
      return $this->SwiftKodu;
    }

    /**
     * @param string $SwiftKodu
     * @return \FurkanMeclis\SuratKargo\Data\EIhracatOdemeBilgisi
     */
    public function setSwiftKodu($SwiftKodu)
    {
      $this->SwiftKodu = $SwiftKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getSubeAdi()
    {
      return $this->SubeAdi;
    }

    /**
     * @param string $SubeAdi
     * @return \FurkanMeclis\SuratKargo\Data\EIhracatOdemeBilgisi
     */
    public function setSubeAdi($SubeAdi)
    {
      $this->SubeAdi = $SubeAdi;
      return $this;
    }

}
