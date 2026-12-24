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

final class MolangVersion{
	private function __construct(){}
	public const INVALID = -1;
	public const BEFORE_VERSIONING = 0;
	public const INITIAL = 1;
	public const FIXED_ITEM_REMAINING_USE_DURATION_QUERY = 2;
	public const EXPRESSION_ERROR_MESSAGES = 3;
	public const UNEXPECTED_OPERATOR_ERRORS = 4;
	public const CONDITIONAL_OPERATOR_ASSOCIATIVITY = 5;
	public const COMPARISON_AND_LOGICAL_OPERATOR_PRECEDENCE = 6;
	public const DIVIDE_BY_NEGATIVE_VALUE = 7;
	public const FIXED_CAPE_FLAP_AMOUNT_QUERY = 8;
	public const QUERY_BLOCK_PROPERTY_RENAMED_TO_STATE = 9;
	public const DEPRECATE_OLD_BLOCK_QUERY_NAMES = 10;
	public const DEPRECATED_SNIFFER_AND_CAMEL_QUERIES = 11;
	public const LEAF_SUPPORTING_IN_FIRST_SOLID_BLOCK_BELOW = 12;
	public const NUM_VALID_VERSIONS = 14;
	public const LATEST = 13;
	public const HARDCODED_MOLANG = 13;
}
