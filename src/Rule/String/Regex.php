<?php

declare(strict_types=1);

namespace SimpleAsFuck\Validator\Rule\String;

use SimpleAsFuck\Validator\Factory\Exception;
use SimpleAsFuck\Validator\Factory\UnexpectedValueException;
use SimpleAsFuck\Validator\Model\RuleChain;
use SimpleAsFuck\Validator\Model\Validated;
use SimpleAsFuck\Validator\Model\ValueMust;
use SimpleAsFuck\Validator\Rule\General\Rule;

/**
 * @template Tstring of string
 * @extends Rule<Tstring, Tstring>
 */
final class Regex extends Rule
{
    /**
     * @param non-empty-string $pattern
     * @param Tstring $value
     * @param non-empty-string $valueName
     * @param int-mask-of<PREG_OFFSET_CAPTURE|PREG_UNMATCHED_AS_NULL> $flags
     * @return Rule<Tstring, Tstring>
     */
    public static function make(
        string $pattern,
        string $value,
        string $valueName = 'variable',
        Exception $exceptionFactory = new UnexpectedValueException(),
        int $flags = 0,
    ): Rule {
        /** @phpstan-ignore-next-line return.type */
        return new Regex(
            $exceptionFactory,
            /** @phpstan-ignore-next-line argument.type */
            new RuleChain(),
            new Validated($value),
            $valueName,
            $pattern,
            $flags,
        );
    }

    /**
     * @param RuleChain<covariant Tstring> $ruleChain
     * @param Validated<covariant mixed> $validated
     * @param non-empty-string $valueName
     * @param non-empty-string $pattern
     * @param int-mask-of<PREG_OFFSET_CAPTURE|PREG_UNMATCHED_AS_NULL> $flags
     */
    public function __construct(
        Exception $exceptionFactory,
        RuleChain $ruleChain,
        Validated $validated,
        string $valueName,
        private readonly string $pattern,
        private readonly int $flags = 0
    ) {
        parent::__construct($exceptionFactory, $ruleChain, $validated, $valueName);
    }

    /**
     * @param Tstring $value
     * @return Tstring
     */
    protected function validate($value): string
    {
        $result = preg_match($this->pattern, $value, $matches, $this->flags);
        if ($result === 0) {
            throw new ValueMust('match regex: \''.$this->pattern.'\'');
        }
        if ($result === false) {
            throw new \RuntimeException('Regex failed with pater: \''.$this->pattern.'\'');
        }

        return $value;
    }
}
