<?php

/*
 * This file is part of BedrockProtocol.
 * Copyright (C) 2014-2022 PocketMine Team <https://github.com/pmmp/BedrockProtocol>
 *
 * BedrockProtocol is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 */

declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol\types;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

final class AttributeValueString extends AttributeValue{
	public const ID = AttributeValueType::STRING;
	public const OPERATION_OVERRIDE = StringAttributeOperation::OVERRIDE;

	public function __construct(
		private string $value,
		private ?int $operation = null
	){}

	public function getTypeId() : int{ return self::ID; }
	public function getValue() : string{ return $this->value; }
	public function getOperation() : ?int{ return $this->operation; }

	public static function read(ByteBufferReader $in) : self{
		return new self(CommonTypes::getString($in), CommonTypes::readOptional($in, LE::readSignedInt(...)));
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->value);
		CommonTypes::writeOptional($out, $this->operation, LE::writeSignedInt(...));
	}
}
