<?php

namespace FurkanMeclis\SuratKargo\Data;

class TeslimatiYapilanGuneGoreKargoBilgileriResult
{

    /**
     * @var string $schema
     */
    protected $schema = null;

    /**
     * @var string $any
     */
    protected $any = null;

    /**
     * @param string $schema
     * @param string $any
     */
    public function __construct($schema, $any)
    {
      $this->schema = $schema;
      $this->any = $any;
    }

    /**
     * @return string
     */
    public function getSchema()
    {
      return $this->schema;
    }

    /**
     * @param string $schema
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatiYapilanGuneGoreKargoBilgileriResult
     */
    public function setSchema($schema)
    {
      $this->schema = $schema;
      return $this;
    }

    /**
     * @return string
     */
    public function getAny()
    {
      return $this->any;
    }

    /**
     * @param string $any
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatiYapilanGuneGoreKargoBilgileriResult
     */
    public function setAny($any)
    {
      $this->any = $any;
      return $this;
    }

}
