<?php
namespace Lexten\Service;

class ContainerDIService
{
    private const PHP_TYPES = [
        'int',
        'float',
        'string',
        'bool',
        'array',
        'object',
        'callable',
        'iterable',
        'mixed',
        'void',
        'null',
        'never',
        'self',
        'static',
        'parent'
    ];

    private $_singletons = [];

    /**
     * Get dependencies of a class in __construct().
     * 
     * @param string $className: name of the class
     * 
     * @return array: array of all dependent classes
     * @throws Exception
     */
    public function getDependencies(string $className): array
    {
        $reflection = new \ReflectionClass($className);
        $constructor = $reflection->getConstructor();
        $params = [];
        $dependentOnClasses = [];

        if($constructor){
            $params = $constructor->getParameters();

            foreach ($params as $key => $param) {
                $paramType = $param->getType();
                if(!$paramType)
                    throw new \Exception("ContainerDIService - {$className} - invalid type \${$param->getName()}.");

                $paramTypeName = $paramType->getName();
                if(!$paramTypeName)
                    throw new \Exception("ContainerDIService - {$className} - missing type hint for parameter \${$paramType->getName()}.");

                if(in_array($paramTypeName, $dependentOnClasses)) 
                    throw new \Exception("ContainerDIService - {$className} - you're trying to inject class twice.");

                if(in_array($paramTypeName, self::PHP_TYPES))
                    throw new \Exception("ContainerDIService - {$className} - construct cannot include PHP types.");

                $dependentOnClasses[] = $paramTypeName;
            }
        }
        
        return $dependentOnClasses;
    }

    /**
     * Get class instance with injected dependencies.
     * 
     * @param string $className: name of the class
     * @param bool $registerAsSingleton: Register class as singleton, meaning next time the same class will be returned.
     * @param array $parentDependencies: array of classes that are already injected in the parent class to avoid circular dependencies
     * 
     * @return object: class instance
     */
    public function get(string $className, bool $registerAsSingleton = false, array $parentDependencies = []): object {
        if(isset($this->_singletons[$className]))
            return $this->_singletons[$className];

        $childClasses = [];
        $dependencies = $this->getDependencies($className);
        foreach($dependencies as $dependency){
            if(in_array($dependency, $parentDependencies))
                throw new \Exception("ContainerDIService - {$className} - circular dependency detected - {$dependency}");
            
            $newParentDependencies = [...$parentDependencies, $dependency];
            $childClasses[] = $this->get($dependency, false, $newParentDependencies);
        }

        $newClass = new $className(...array_values($childClasses));
        if($registerAsSingleton)
            $this->_singletons[$className] = $newClass;

        return $newClass;        
    }

    /**
     * Register class as singleton.
     * 
     * @param object $object: instance of the class
     * 
     * @return void
     */
    public function registerSingleton(object $object): void {
        if(!isset($this->_singletons[$object::class]))
            $this->_singletons[$object::class] = $object;
    }
    
}