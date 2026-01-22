<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfBtcButcePazarlamaGrubuIsYeriBolgesi implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var BtcButcePazarlamaGrubuIsYeriBolgesi[] $BtcButcePazarlamaGrubuIsYeriBolgesi
     */
    protected $BtcButcePazarlamaGrubuIsYeriBolgesi = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return BtcButcePazarlamaGrubuIsYeriBolgesi[]
     */
    public function getBtcButcePazarlamaGrubuIsYeriBolgesi()
    {
      return $this->BtcButcePazarlamaGrubuIsYeriBolgesi;
    }

    /**
     * @param BtcButcePazarlamaGrubuIsYeriBolgesi[] $BtcButcePazarlamaGrubuIsYeriBolgesi
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfBtcButcePazarlamaGrubuIsYeriBolgesi
     */
    public function setBtcButcePazarlamaGrubuIsYeriBolgesi(array $BtcButcePazarlamaGrubuIsYeriBolgesi = null)
    {
      $this->BtcButcePazarlamaGrubuIsYeriBolgesi = $BtcButcePazarlamaGrubuIsYeriBolgesi;
      return $this;
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset An offset to check for
     * @return boolean true on success or false on failure
     */
    public function offsetExists($offset)
    {
      return isset($this->BtcButcePazarlamaGrubuIsYeriBolgesi[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return BtcButcePazarlamaGrubuIsYeriBolgesi
     */
    public function offsetGet($offset)
    {
      return $this->BtcButcePazarlamaGrubuIsYeriBolgesi[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param BtcButcePazarlamaGrubuIsYeriBolgesi $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->BtcButcePazarlamaGrubuIsYeriBolgesi[] = $value;
      } else {
        $this->BtcButcePazarlamaGrubuIsYeriBolgesi[$offset] = $value;
      }
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to unset
     * @return void
     */
    public function offsetUnset($offset)
    {
      unset($this->BtcButcePazarlamaGrubuIsYeriBolgesi[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return BtcButcePazarlamaGrubuIsYeriBolgesi Return the current element
     */
    public function current()
    {
      return current($this->BtcButcePazarlamaGrubuIsYeriBolgesi);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->BtcButcePazarlamaGrubuIsYeriBolgesi);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->BtcButcePazarlamaGrubuIsYeriBolgesi);
    }

    /**
     * Iterator implementation
     *
     * @return boolean Return the validity of the current position
     */
    public function valid()
    {
      return $this->key() !== null;
    }

    /**
     * Iterator implementation
     * Rewind the Iterator to the first element
     *
     * @return void
     */
    public function rewind()
    {
      reset($this->BtcButcePazarlamaGrubuIsYeriBolgesi);
    }

    /**
     * Countable implementation
     *
     * @return BtcButcePazarlamaGrubuIsYeriBolgesi Return count of elements
     */
    public function count()
    {
      return count($this->BtcButcePazarlamaGrubuIsYeriBolgesi);
    }

}
