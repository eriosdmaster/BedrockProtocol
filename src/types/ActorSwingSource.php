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

final class ActorSwingSource{
	private function __construct(){}
	public const NONE = 0;
	public const BUILD = 1;
	public const MINE = 2;
	public const INTERACT = 3;
	public const ATTACK = 4;
	public const USE_ITEM = 5;
	public const THROW_ITEM = 6;
	public const DROP_ITEM = 7;
	public const EVENT = 8;
}
