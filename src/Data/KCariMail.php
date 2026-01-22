<?php

namespace FurkanMeclis\SuratKargo\Data;

class KCariMail extends Entity
{

    /**
     * @var string $Mail
     */
    protected $Mail = null;

    /**
     * @var KCariPointer $Carisi
     */
    protected $Carisi = null;

    /**
     * @var KCariMailTuru $Turu
     */
    protected $Turu = null;

    /**
     * @var KSozlesmePointer $Sozlesme
     */
    protected $Sozlesme = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param KCariMailTuru $Turu
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Turu)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Turu = $Turu;
    }

    /**
     * @return string
     */
    public function getMail()
    {
      return $this->Mail;
    }

    /**
     * @param string $Mail
     * @return \FurkanMeclis\SuratKargo\Data\KCariMail
     */
    public function setMail($Mail)
    {
      $this->Mail = $Mail;
      return $this;
    }

    /**
     * @return KCariPointer
     */
    public function getCarisi()
    {
      return $this->Carisi;
    }

    /**
     * @param KCariPointer $Carisi
     * @return \FurkanMeclis\SuratKargo\Data\KCariMail
     */
    public function setCarisi($Carisi)
    {
      $this->Carisi = $Carisi;
      return $this;
    }

    /**
     * @return KCariMailTuru
     */
    public function getTuru()
    {
      return $this->Turu;
    }

    /**
     * @param KCariMailTuru $Turu
     * @return \FurkanMeclis\SuratKargo\Data\KCariMail
     */
    public function setTuru($Turu)
    {
      $this->Turu = $Turu;
      return $this;
    }

    /**
     * @return KSozlesmePointer
     */
    public function getSozlesme()
    {
      return $this->Sozlesme;
    }

    /**
     * @param KSozlesmePointer $Sozlesme
     * @return \FurkanMeclis\SuratKargo\Data\KCariMail
     */
    public function setSozlesme($Sozlesme)
    {
      $this->Sozlesme = $Sozlesme;
      return $this;
    }

}
