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

namespace pocketmine\network\mcpe\protocol\types\inventory;

final class CreativeItemCategory{
	private function __construct(){}
	public const ALL = 0;
	public const CONSTRUCTION = 1;
	public const NATURE = 2;
	public const EQUIPMENT = 3;
	public const ITEMS = 4;
	public const ITEM_COMMAND_ONLY = 5;
	public const UNDEFINED = 6;
}
