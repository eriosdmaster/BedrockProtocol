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

use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use Ramsey\Uuid\UuidInterface;

final class PassengerOfBlockArguments{
	public function __construct(
		public BlockPosition $blockPosition,
		public Vector3 $offset,
		public float $rotation,
		public float $rotationLimit,
		public int $emoteType,
		public int $blockType,
		public UuidInterface $packUUID
	){}

	public static function read(ByteBufferReader $in) : self{
		return new self(
			CommonTypes::getBlockPosition($in),
			CommonTypes::getVector3($in),
			LE::readFloat($in),
			LE::readFloat($in),
			Byte::readUnsigned($in),
			LE::readUnsignedLong($in),
			CommonTypes::getUUID($in)
		);
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::putBlockPosition($out, $this->blockPosition);
		CommonTypes::putVector3($out, $this->offset);
		LE::writeFloat($out, $this->rotation);
		LE::writeFloat($out, $this->rotationLimit);
		Byte::writeUnsigned($out, $this->emoteType);
		LE::writeUnsignedLong($out, $this->blockType);
		CommonTypes::putUUID($out, $this->packUUID);
	}
}
