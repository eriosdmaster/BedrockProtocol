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
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

final class MatchmakingStateOptions{
	public function __construct(
		public ?string $triggeringPlayerName = null,
		public ?bool $triggeredByLocalPlayer = null
	){}

	public static function read(ByteBufferReader $in) : self{
		return new self(
			CommonTypes::readOptional($in, CommonTypes::getString(...)),
			CommonTypes::readOptional($in, CommonTypes::getBool(...))
		);
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::writeOptional($out, $this->triggeringPlayerName, CommonTypes::putString(...));
		CommonTypes::writeOptional($out, $this->triggeredByLocalPlayer, CommonTypes::putBool(...));
	}
}
